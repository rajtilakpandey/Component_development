<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use UserStory\Story22\Model\PopupFactory;

class Delete extends Action
{
    protected $popupFactory;

    public function __construct(
        Action\Context $context,
        PopupFactory $popupFactory
    )
    {
        $this->popupFactory = $popupFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            try {
                $model = $this->popupFactory->create();
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The popup has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find a popup to delete.'));
        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}

