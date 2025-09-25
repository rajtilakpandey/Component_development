<?php
namespace UserStory\Story2\Plugin;

use Magento\Catalog\Block\Product\ListProduct;

class ProductLogoPlugin
{
    public function afterGetProductDetailsHtml(ListProduct $subject, $result, $product)
    {
        $price = $product->getPrice();
        if ($price < 60) {
            $logoHtml = $subject->getLayout()
                ->createBlock(\Magento\Framework\View\Element\Template::class)
                ->setTemplate('UserStory_Story2::product/discount_logo.phtml')
                ->setData('product', $product)
                ->toHtml();

            return $logoHtml . $result;
        }
        return $result;
    }
}
