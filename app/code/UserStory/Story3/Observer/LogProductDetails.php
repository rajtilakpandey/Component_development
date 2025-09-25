<?php
namespace UserStory\Story3\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;
use Magento\InventoryApi\Api\SourceItemRepositoryInterface;
use Magento\InventorySalesAdminUi\Model\GetSalableQuantityDataBySku;
use Magento\Framework\Api\SearchCriteriaBuilder;

class LogProductDetails implements ObserverInterface
{
    protected $logger;
    protected $sourceItemRepository;
    protected $getSalableQuantityDataBySku;
    protected $searchCriteriaBuilder;

    public function __construct(
        LoggerInterface $logger,
        SourceItemRepositoryInterface $sourceItemRepository,
        GetSalableQuantityDataBySku $getSalableQuantityDataBySku,
        SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
        $this->logger = $logger;
        $this->sourceItemRepository = $sourceItemRepository;
        $this->getSalableQuantityDataBySku = $getSalableQuantityDataBySku;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
    }

    public function execute(Observer $observer)
    {
        $product = $observer->getEvent()->getProduct();
        if (!$product) {
            return;
        }

        $sku   = $product->getSku();
        $price = $product->getPrice();
        $name  = $product->getName();

        // Build search criteria for this SKU
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter('sku', $sku, 'eq')
            ->create();

        // Get quantity per source
        $sourceItems = $this->sourceItemRepository->getList($searchCriteria);
        $qtyPerSource = [];
        foreach ($sourceItems->getItems() as $sourceItem) {
            $qtyPerSource[] = sprintf(
                "Source: %s, Qty: %s",
                $sourceItem->getSourceCode(),
                $sourceItem->getQuantity()
            );
        }

        // Get salable quantity
        $salableQtyData = $this->getSalableQuantityDataBySku->execute($sku);
        $salableQty = [];
        foreach ($salableQtyData as $item) {
            $salableQty[] = sprintf(
                "Stock %s: %s",
                $item['stock_name'],
                $item['qty']
            );
        }

        // Log everything
        $this->logger->info('[Story3a] Product Details:');
        $this->logger->info("Name: $name");
        $this->logger->info("SKU: $sku");
        $this->logger->info("Price: $price");
        $this->logger->info("Quantity Per Source: " . implode('; ', $qtyPerSource));
        $this->logger->info("Salable Quantity: " . implode('; ', $salableQty));
    }
}
