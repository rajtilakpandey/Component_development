<?php
namespace Training\EventsAndObserversHandsOn\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;

class NoteObserver implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        // Get the controller action object
        $controller = $observer->getEvent()->getControllerAction();
        
        // Add a simple message before action runs
        echo "<p style='color:green;'>Observer says: Hello from Event!</p>";
    }
}
