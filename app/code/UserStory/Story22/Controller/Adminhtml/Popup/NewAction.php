<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;

class NewAction extends Action
{
    public function execute()
    {
        $this->_forward('edit');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}