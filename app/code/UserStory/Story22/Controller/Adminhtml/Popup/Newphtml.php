<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Newphtml extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    )
    {
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('New Popup (PHTML)'));
        return $resultPage;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}
