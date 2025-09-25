<?php
namespace UserStory\Story4\Observer;


use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\RouterList;


class LogRouters implements ObserverInterface
{
private $logger;
private $routerList;


public function __construct(
LoggerInterface $logger,
RouterList $routerList
) {
$this->logger = $logger;
$this->routerList = $routerList;
}


public function execute(Observer $observer)
{
try {
// RouterList is iterable; iterate to get router instances
foreach ($this->routerList as $routerId => $routerInstance) {
$this->logger->info(sprintf('UserStory_Story4 - router id: %s, class: %s', $routerId, get_class($routerInstance)));
}
} catch (\Throwable $e) {
$this->logger->error('UserStory_Story4 - failed to list routers: ' . $e->getMessage());
}
}
}