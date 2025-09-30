<?php
namespace UserStory\Story14\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer as EventObserver;

class CheckLowStock implements ObserverInterface
{
    protected $eventManager;
    protected $stockRegistry;
    protected $scopeConfig;
    const XML_PATH_LOW_STOCK_THRESHOLD = 'story14_general/general_config/low_stock_threshold';

    public function __construct(
        \Magento\Framework\Event\ManagerInterface $eventManager,
        \Magento\CatalogInventory\Api\StockRegistryInterface $stockRegistry,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->eventManager = $eventManager;
        $this->stockRegistry = $stockRegistry;
        $this->scopeConfig = $scopeConfig;
    }

    public function execute(EventObserver $observer)
    {
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $observer->getEvent()->getProduct();
        $stockItem = $this->stockRegistry->getStockItem($product->getId());
        $currentQty = $stockItem->getQty();

        // Check if quantity is below the threshold and it's marked as In Stock
        $lowStockThreshold = $this->scopeConfig->getValue(
            self::XML_PATH_LOW_STOCK_THRESHOLD,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );

        if ($currentQty < $lowStockThreshold && $stockItem->getIsInStock()) {
            
            // Dispatch the custom event, passing product and quantity data
            $this->eventManager->dispatch('story14_product_low_inventory', [
                'product' => $product,
                'current_qty' => $currentQty,
                'threshold' => $lowStockThreshold
            ]);
        }
    }
}