<?php
namespace UserStory\Story22\Block;

use Magento\Framework\View\Element\Template;
use UserStory\Story22\Model\ResourceModel\Popup\CollectionFactory;

class Popup extends Template
{
    protected $collectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
    )
    {
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    public function getActivePopup()
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('is_active', 1);
        $collection->setPageSize(1);
        return $collection->getFirstItem();
    }
}
