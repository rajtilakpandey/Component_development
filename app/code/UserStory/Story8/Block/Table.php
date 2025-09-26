<?php
namespace UserStory\Story8\Block;

use Magento\Framework\View\Element\Template;
use UserStory\Story8\Model\ResourceModel\Employee\CollectionFactory;

class Table extends Template
{
    protected $_collectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    public function getEmployeeCollection()
    {
        return $this->_collectionFactory->create();
    }
}
