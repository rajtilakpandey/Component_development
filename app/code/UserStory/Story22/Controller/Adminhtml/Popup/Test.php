<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;

class Test extends Action
{
    public function execute()
    {
        echo "Hello World";
        exit;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}
