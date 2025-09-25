<?php
namespace UserStory\Story5\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;

class HelloWorld extends Action
{
    protected $resultRedirectFactory;

    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    public function execute()
    {
        // Redirect to a specific product (example product ID: 1)
        return $this->resultRedirectFactory->create()->setPath('catalog/product/view', ['id' => 1]);
    }
}
