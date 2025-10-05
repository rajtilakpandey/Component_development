<?php
namespace UserStory\Story22\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Popup extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('userstory_story22_popup', 'popup_id');
    }
}
