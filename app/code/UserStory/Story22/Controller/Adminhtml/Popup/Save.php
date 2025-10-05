<?php
namespace UserStory\Story22\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use UserStory\Story22\Model\PopupFactory;
use Psr\Log\LoggerInterface;

class Save extends Action
{
    protected $popupFactory;
    protected $logger;

    public function __construct(
        Context $context,
        PopupFactory $popupFactory,
        LoggerInterface $logger
    )
    {
        $this->popupFactory = $popupFactory;
        $this->logger = $logger;
        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $this->logger->info('Save controller executed', ['data' => $data]);
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            $model = $this->popupFactory->create();
            $id = $this->getRequest()->getParam('id');
            if ($id) {
                $model->load($id);
            }
            $model->setData($data);
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('Popup has been saved.'));
                $this->logger->info('Popup saved successfully', ['id' => $model->getId()]);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                $this->logger->error('Error saving popup', ['error' => $e->getMessage()]);
            }
        }
        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('UserStory_Story22::popup');
    }
}
