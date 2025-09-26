<?php
namespace UserStory\Story8\Model\ResourceModel\Employee;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \UserStory\Story8\Model\Employee::class,
            \UserStory\Story8\Model\ResourceModel\Employee::class
        );
    }
}
