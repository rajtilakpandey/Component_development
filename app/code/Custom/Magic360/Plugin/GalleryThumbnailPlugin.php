<?php
namespace Custom\Magic360\Plugin;

class GalleryThumbnailPlugin
{
    /**
     * Core registry
     *
     * @var \Magento\Framework\Registry
     */
    protected $coreRegistry;

    /**
     * @param \Magento\Framework\Registry $registry
     */
    public function __construct(
        \Magento\Framework\Registry $registry
    ) {
        $this->coreRegistry = $registry;
    }

    /**
     * Replace the default 360 icon with the product's base image
     *
     * @param \MagicToolbox\Magic360\Block\Product\View\Gallery $subject
     * @param string $result The original HTML
     * @return string The modified HTML
     */
    public function afterGetRenderedHtml(\MagicToolbox\Magic360\Block\Product\View\Gallery $subject, $result)
    {
        $product = $this->coreRegistry->registry('product');
        if (!$product) {
            return $result;
        }

        $imageUrl = $subject->getImageUrl($product, 'product_base_image');
        if (!$imageUrl) {
            return $result;
        }

        $options = json_decode($subject->getOptions(), true);
        $defaultIconPath = isset($options['product']['icon']) ? $options['product']['icon'] : '';

        if ($defaultIconPath && strpos($result, $defaultIconPath) !== false) {
            $result = str_replace($defaultIconPath, $imageUrl, $result);
        }

        return $result;
    }
}
