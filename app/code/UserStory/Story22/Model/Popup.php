<?php
namespace UserStory\Story22\Model;

use Magento\Framework\Model\AbstractModel;

class Popup extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\UserStory\Story22\Model\ResourceModel\Popup::class);
    }
}
