<?php
namespace Training\ViewModelHandsOn\Controller\Test;

use Magento\Framework\App\Action\Action;

class Index extends Action
{

    public function execute()
    {
        // Just load layout (Magento will use layout + template + view model)
        $this->_view->loadLayout();
        $this->_view->renderLayout();
    }
}
