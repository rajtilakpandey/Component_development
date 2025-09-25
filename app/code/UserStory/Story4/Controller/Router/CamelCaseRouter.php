<?php
namespace UserStory\Story4\Controller\Router;


use Magento\Framework\App\RouterInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ActionFactory;
use Psr\Log\LoggerInterface;


class CamelCaseRouter implements RouterInterface
{
private $actionFactory;
private $logger;


public function __construct(
ActionFactory $actionFactory,
LoggerInterface $logger
) {
$this->actionFactory = $actionFactory;
$this->logger = $logger;
}


public function match(RequestInterface $request)
{
$path = trim($request->getPathInfo(), '/');
if (empty($path)) {
return null; // not our responsibility
}


// We're only handling single-token CamelCase paths, e.g. /ContactIndexIndex or /BlogPostView
// Split CamelCase tokens: each token starts with uppercase letter
if (preg_match_all('/([A-Z][a-z0-9]*)/', $path, $matches)) {
$parts = $matches[0];
if (count($parts) >= 3) {
$front = strtolower($parts[0]);
$controller = strtolower($parts[1]);
$action = strtolower($parts[2]);


// Set the request up so the standard routers (ActionList) can find the controller
$request->setModuleName($front)
->setControllerName($controller)
->setActionName($action)
->setPathInfo(sprintf('/%s/%s/%s', $front, $controller, $action));


$this->logger->info(sprintf('UserStory_Story4 - CamelCaseRouter matched %s -> %s/%s/%s', $path, $front, $controller, $action));


// Forward action — instruct front controller to re-run routing on the modified request
return $this->actionFactory->create('Magento\\Framework\\App\\Action\\Forward');
}
}


return null; // not matched
}
}