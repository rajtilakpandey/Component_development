<?php
namespace UserStory\Story2\Plugin;

use Magento\Catalog\Pricing\Price\FinalPrice;

class ProductPricePlugin
{
    public function afterGetValue(FinalPrice $subject, $result)
    {
        $product = $subject->getProduct();
        $price = $product->getPrice();

        if ($price >= 20 && $price < 50) {
            $discounted = $price * 0.85; // 15% off
            return $discounted;
        }

        return $result;
    }
}
