<?php
namespace UserStory\Story8\Model;

use Magento\Framework\Model\AbstractModel;

class Employee extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\UserStory\Story8\Model\ResourceModel\Employee::class);
    }
}
