<?php
namespace UserStory\Story20\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\InventorySalesApi\Api\GetProductSalableQtyInterface;

class Data extends AbstractHelper
{
    /**
     * @var GetProductSalableQtyInterface
     */
    protected $getProductSalableQty;

    /**
     * @param Context $context
     * @param GetProductSalableQtyInterface $getProductSalableQty
     */
    public function __construct(
        Context $context,
        GetProductSalableQtyInterface $getProductSalableQty
    ) {
        $this->getProductSalableQty = $getProductSalableQty;
        parent::__construct($context);
    }

    /**
     * @param string $sku
     * @param int $stockId
     * @return float
     */
    public function getProductSalableQty($sku, $stockId)
    {
        try {
            return $this->getProductSalableQty->execute($sku, $stockId);
        } catch (\Exception $e) {
            return 0;
        }
    }
}
