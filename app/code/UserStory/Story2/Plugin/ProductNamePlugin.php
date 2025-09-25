<?php
namespace UserStory\Story2\Plugin;

use Magento\Catalog\Model\Product;

class ProductNamePlugin
{
    // public function afterGetName(Product $subject, $result)
    // {
    //     if ($subject->getFinalPrice() < 60) {
    //         return $result . " On Sale!";
    //     }
    //     return $result;
    // }

    public function afterGetName(Product $subject, $result)
{
    try {
        $price = $subject->getPrice(); // safer than getFinalPrice
        if (is_numeric($price) && $price < 60) {
            return $result . " On Sale!";
        }
    } catch (\Throwable $e) {
        // Log without breaking site
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/plugin_errors.log');
        $logger = new \Zend\Log\Logger();
        $logger->addWriter($writer);
        $logger->err("ProductNamePlugin error: " . $e->getMessage());
    }
    return $result;
}

}
