<?php
namespace UserStory\Story14\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer as EventObserver;
// Inject appropriate classes for email/logging (e.g., Email model, Logger)

class SendLowStockNotification implements ObserverInterface
{
    protected $logger;
    // protected $transportBuilder; // for sending email

    public function __construct(\Psr\Log\LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function execute(EventObserver $observer)
    {
        $product = $observer->getEvent()->getProduct();
        $qty = $observer->getEvent()->getCurrentQty();
        $threshold = $observer->getEvent()->getThreshold();
        
        $message = sprintf(
            "LOW STOCK ALERT: Product '%s' (SKU: %s) has fallen below the threshold (%d). Current Qty: %d.",
            $product->getName(),
            $product->getSku(),
            $threshold,
            $qty
        );

        // **Action:** Log the notification (or replace with email logic)
        $this->logger->alert('Story14 Low Stock Notification: ' . $message);
        
        // If sending an email, use $this->transportBuilder to send the notification
    }
}