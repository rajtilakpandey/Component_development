<?php
namespace UserStory\Story2\Plugin;

use Magento\Catalog\Model\Product;

class ProductNamePlugin
{
    public function afterGetName(Product $subject, $result)
    {
        $price = $subject->getPrice();

        if ($price < 20) {
            return $result . " WholeSale !!";
        } elseif ($price >= 20 && $price < 50) {
            return $result . " Super Sale!!";
        } else {
            return $result . " Premium !!";
        }
    }
}
