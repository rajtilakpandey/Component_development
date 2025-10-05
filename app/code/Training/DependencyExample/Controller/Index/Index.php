<?php
namespace Training\DependencyExample\Controller\Index;

class Index extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $_pageFactory;

    /**
     * @param \Magento\Framework\App\Action\Context $context
     */
    public function __construct(
       \Magento\Framework\App\Action\Context $context,
       \Magento\Framework\View\Result\PageFactory $pageFactory
    )
    {
        $this->_pageFactory = $pageFactory;
        return parent::__construct($context);
    }
    /**
     * View page action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $page = $this->_pageFactory->create();
        $page->getConfig()->getTitle()->set('Dependency injection in magento 2');
        return $page;
    }
}


// <?php
// namespace Training\DiDemo\Controller\Test;

// use Magento\Framework\App\Action\Action;
// use Magento\Framework\App\Action\Context;
// use Magento\Framework\App\ObjectManager;
// use Training\DiDemo\Model\Greeting;

// class Index extends Action
// {
//     public function __construct(Context $context)
//     {
//         parent::__construct($context);
//     }

//     public function execute()
//     {
//         // Get instance of Greeting using Object Manager directly
//         $greeting = ObjectManager::getInstance()->get(Greeting::class);
//         echo $greeting->getMessage();
//         exit;
//     }
// }
