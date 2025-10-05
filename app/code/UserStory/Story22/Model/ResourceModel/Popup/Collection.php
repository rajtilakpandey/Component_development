<?php
namespace UserStory\Story22\Model\ResourceModel\Popup;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'popup_id';

    protected function _construct()
    {
        $this->_init(
            \UserStory\Story22\Model\Popup::class,
            \UserStory\Story22\Model\ResourceModel\Popup::class
        );
    }
}
