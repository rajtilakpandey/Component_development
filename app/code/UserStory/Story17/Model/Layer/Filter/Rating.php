<?php
namespace UserStory\Story17\Model\Layer\Filter;

use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\Filter\ItemFactory;
use Magento\Catalog\Model\Layer\Filter\Item\DataBuilder; // New required dependency
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Registry; // New required dependency
use Magento\Store\Model\StoreManagerInterface;
use Magento\Review\Model\ResourceModel\Rating\Option\Vote\CollectionFactory as RatingCollectionFactory;
use Magento\Catalog\Model\Layer;

class Rating extends AbstractFilter
{
    /**
     * @var RatingCollectionFactory
     */
    protected $ratingCollectionFactory;

    /**
     * Rating ranges mapped to the percentage aggregation (0-100 scale).
     * @var array
     */
    protected $ratingRanges = [
        '5' => ['from' => 80, 'label' => '5 Stars'],
        '4' => ['from' => 60, 'label' => '4 Stars & Up'],
        '3' => ['from' => 40, 'label' => '3 Stars & Up'],
        '2' => ['from' => 20, 'label' => '2 Stars & Up'],
        '1' => ['from' => 0,  'label' => '1 Star & Up'],
    ];

    /**
     * @param ItemFactory $filterItemFactory
     * @param StoreManagerInterface $storeManager
     * @param Layer $layer
     * @param DataBuilder $itemDataBuilder // The dependency that was causing the error
     * @param Registry $registry
     * @param RatingCollectionFactory $ratingCollectionFactory
     * @param array $data
     */
    public function __construct(
        ItemFactory $filterItemFactory,
        StoreManagerInterface $storeManager,
        Layer $layer,
        DataBuilder $itemDataBuilder, // REQUIRED FIX
        Registry $registry, // Added for completeness, often required
        RatingCollectionFactory $ratingCollectionFactory,
        array $data = []
    ) {
        $this->ratingCollectionFactory = $ratingCollectionFactory;

        // The corrected parent constructor call
        parent::__construct(
            $filterItemFactory,
            $storeManager,
            $layer,
            $itemDataBuilder, // Now passing the correct type
            $data
        );
    }

    /**
     * Apply filter to product collection
     *
     * @param RequestInterface $request
     * @return $this
     */
    // public function apply(RequestInterface $request)
    // {
    //     $ratingKey = $request->getParam($this->getRequestVar());
        
    //     if (empty($ratingKey) || !isset($this->ratingRanges[$ratingKey])) {
    //         return $this;
    //     }

    //     $fromPercent = $this->ratingRanges[$ratingKey]['from'];

    //     // Apply the filter using an inner join on the rating aggregation table
    //     $this->getLayer()->getProductCollection()->getSelect()
    //         ->joinInner(
    //             ['rating_agg' => $this->ratingCollectionFactory->create()->getTable('rating_option_vote_aggregated')],
    //             "e.entity_id = rating_agg.entity_pk_value",
    //             []
    //         )
    //         ->where("rating_agg.percent >= ?", $fromPercent);

    //     $state = $this->_createItem(
    //         $this->ratingRanges[$ratingKey]['label'],
    //         $ratingKey
    //     );

    //     $this->getLayer()->getState()->addFilter($state);

    //     return $this;
    // }

    // ...
public function apply(RequestInterface $request)
{
    $ratingKey = $request->getParam($this->getRequestVar());
    
    if (empty($ratingKey) || !isset($this->ratingRanges[$ratingKey])) {
        return $this;
    }

    $fromPercent = $this->ratingRanges[$ratingKey]['from'];
    
    // **>> FIX: Ensure we only select unique product IDs.**
    $productCollection = $this->getLayer()->getProductCollection();
    $productCollection->getSelect()->distinct(true); // <-- THIS IS THE FIX

    // Apply the filter using an inner join on the rating aggregation table
    $productCollection->getSelect()
        ->joinInner(
            ['rating_agg' => $this->ratingCollectionFactory->create()->getTable('rating_option_vote_aggregated')],
            "e.entity_id = rating_agg.entity_pk_value",
            []
        )
        ->where("rating_agg.percent >= ?", $fromPercent);

    // ... rest of the apply method remains the same ...
    
    $state = $this->_createItem(
        $this->ratingRanges[$ratingKey]['label'],
        $ratingKey
    );

    $this->getLayer()->getState()->addFilter($state);

    return $this;
}
    /**
     * Get filter name
     *
     * @return string
     */
    public function getName()
    {
        return __('Product Rating');
    }

    /**
     * Get data for filter items (used to generate the filter links and counts)
     *
     * @return array
     */
    protected function _getItemsData()
    {
        $data = [];
        $productCollection = $this->getLayer()->getProductCollection();
        
        foreach ($this->ratingRanges as $key => $range) {
            $count = $this->getProductCountForRating($productCollection, $range['from']);

            if ($count > 0) {
                $data[] = [
                    'label' => __($range['label']),
                    'value' => $key,
                    'count' => $count,
                ];
            }
        }
        return $data;
    }

    /**
     * Calculates the product count for a given minimum rating percentage.
     *
     * @param \Magento\Catalog\Model\ResourceModel\Product\Collection $collection
     * @param int $fromPercent
     * @return int
     */
    protected function getProductCountForRating($collection, $fromPercent)
    {
        // Use a cloned collection to avoid contaminating the main product collection
        $countCollection = clone $collection;
        
        // Ensure the count operation is not affected by current filters, only the base category/search context
        $countCollection->getSelect()->reset(\Magento\Framework\DB\Select::COLUMNS);
        $countCollection->getSelect()->columns(['count' => new \Zend_Db_Expr('COUNT(DISTINCT e.entity_id)')]);
        
        // Join and filter by rating percentage
        $countCollection->getSelect()
            ->joinInner(
                ['rating_agg_count' => $this->ratingCollectionFactory->create()->getTable('rating_option_vote_aggregated')],
                "e.entity_id = rating_agg_count.entity_pk_value",
                []
            )
            ->where("rating_agg_count.percent >= ?", $fromPercent);
            
        // Get the count
        return (int)$countCollection->getConnection()->fetchOne($countCollection->getSelect());
    }

    /**
     * Get request variable name (e.g., /category-url/?rating=4)
     *
     * @return string
     */
    public function getRequestVar()
    {
        return 'rating';
    }
}