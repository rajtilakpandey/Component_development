<?php
namespace UserStory\Story5\Controller\Admin;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;

class Secret extends Action
{
    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    public function execute()
    {
        $access = $this->getRequest()->getParam('access');
        if ($access === 'True') {
            echo "Welcome to the secret admin page!";
        } else {
            echo "Access Denied. Set access=true in the URL.";
        }
        exit;
    }
}
