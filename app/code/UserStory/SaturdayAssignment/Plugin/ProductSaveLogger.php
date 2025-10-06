<?php
namespace UserStory\SaturdayAssignment\Plugin;

use Magento\Catalog\Model\Product;
use Psr\Log\LoggerInterface;

class ProductSaveLogger
{
    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @param LoggerInterface $logger
     */
    public function __construct(
        LoggerInterface $logger
    ) {
        $this->logger = $logger;
    }

    /**
     * @param Product $subject
     * @param Product $result
     * @return Product
     */
    public function afterSave(
        Product $subject,
        $result
    ) {
        $this->logger->info('Product saved: ' . $result->getName());
        return $result;
    }
}
