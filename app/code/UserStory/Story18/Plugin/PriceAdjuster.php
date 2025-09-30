<?php
namespace UserStory\Story18\Plugin;

use Magento\Catalog\Model\Product\Type\Price;
use Magento\Catalog\Model\Product;

class PriceAdjuster
{
    const ADJUSTMENT_AMOUNT = 1.79;

    /**
     * Around plugin on getPrice to adjust the displayed price on Product and Category pages.
     * * @param Price $subject
     * @param callable $proceed
     * @param Product $product
     * @return float
     */
    public function aroundGetPrice(
        Price $subject,
        callable $proceed,
        Product $product
    ) {
        // 1. Get the original price calculated by core Magento logic
        $originalPrice = $proceed($product);

        // 2. Apply the fixed adjustment
        $adjustedPrice = (float)$originalPrice + self::ADJUSTMENT_AMOUNT;

        return $adjustedPrice;
    }
}