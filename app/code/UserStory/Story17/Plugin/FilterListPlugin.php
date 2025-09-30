<?php
namespace UserStory\Story17\Plugin;

use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\FilterList;
use Magento\Framework\ObjectManagerInterface;

class FilterListPlugin
{
    protected $objectManager;

    public function __construct(
        ObjectManagerInterface $objectManager
    ) {
        $this->objectManager = $objectManager;
    }

    /**
     * Add the custom rating filter to the list of available filters.
     *
     * @param FilterList $subject
     * @param array $filters
     * @param Layer $layer
     * @return array
     */
    public function afterGetFilters(
        FilterList $subject,
        array $filters,
        Layer $layer
    ) {
        // Instantiate the virtual type and pass the current layer object
        $ratingFilter = $this->objectManager->create(\UserStoryRatingFilter::class, ['layer' => $layer]);
        
        // Add the custom filter to the list
        array_unshift($filters, $ratingFilter);

        return $filters;
    }
}