<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use UserStory\Story22\Model\PopupFactory;

class Edit extends Action
{
    protected $resultPageFactory;
    protected $popupFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        PopupFactory $popupFactory
    )
    {
        $this->resultPageFactory = $resultPageFactory;
        $this->popupFactory = $popupFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $model = $this->popupFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This popup no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? $model->getTitle() : __('New Popup'));
        return $resultPage;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}
