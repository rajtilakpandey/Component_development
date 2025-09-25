<?php
namespace UserStory\Story3\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;

class LogProductHtml implements ObserverInterface
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function execute(Observer $observer)
    {
        $response = $observer->getEvent()->getControllerAction()->getResponse();
        $html = $response->getBody();

        $this->logger->info('[Story3] Product Page HTML: ');
        $this->logger->info($html);
    }
}
