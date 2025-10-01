<?php
namespace Training\EventsAndObserversHandsOn\Controller\Note;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;

class Index extends Action
{
    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    public function execute()
    {
        echo "<p>This is the frontend page content.</p>";
        // exit;
    }
}
