<?php
namespace UserStory\Story5\Plugin;

class ProductViewPlugin
{
    public function afterToHtml(\Magento\Catalog\Block\Product\View $subject, $result)
    {
        // Append custom text to product page
        return $result . '<p style="color:red; font-weight:bold;">Hello from Plugin!</p>';
    }
}
