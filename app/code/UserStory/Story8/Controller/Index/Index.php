<?php
namespace UserStory\Story8\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use UserStory\Story8\Model\EmployeeFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;

class Index extends Action
{
    protected $_pageFactory;
    protected $employeeFactory;
    private $dataPersistor;

    public function __construct(
        Context $context,
        PageFactory $pageFactory,
        EmployeeFactory $employeeFactory,
        DataPersistorInterface $dataPersistor
    ) {
        $this->_pageFactory = $pageFactory;
        $this->employeeFactory = $employeeFactory;
        $this->dataPersistor = $dataPersistor;
        parent::__construct($context);
    }

    public function execute()
    {
        if ($this->getRequest()->isPost()) {
            $data = $this->getRequest()->getPostValue();
            $model = $this->employeeFactory->create();
            $model->setData($data);
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('Employee saved successfully.'));
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the employee.'));
            }
            return $this->_redirect('*/*/');
        }
        return $this->_pageFactory->create();
    }
}
