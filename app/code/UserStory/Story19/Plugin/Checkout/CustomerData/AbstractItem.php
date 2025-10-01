<?php
namespace UserStory\Story19\Plugin\Checkout\CustomerData;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\CustomerData\AbstractItem as Subject;
use Magento\Quote\Model\Quote\Item;
use Psr\Log\LoggerInterface;
use Magento\Catalog\Helper\Image;

class AbstractItem
{
    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var Image
     */
    protected $imageHelper;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param LoggerInterface $logger
     * @param Image $imageHelper
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        LoggerInterface $logger,
        Image $imageHelper
    ) {
        $this->productRepository = $productRepository;
        $this->logger = $logger;
        $this->imageHelper = $imageHelper;
    }

    /**
     * @param Subject $subject
     * @param array $result
     * @param Item $item
     * @return array
     */
    public function afterGetItemData(Subject $subject, array $result, Item $item): array
    {
        $product = $item->getProduct();
        $crossSellProducts = [];
        $crossSellProductLinks = $product->getCrossSellProductLinks();

        if ($crossSellProductLinks) {
            $i = 0;
            foreach ($crossSellProductLinks as $link) {
                if ($i >= 2) {
                    break;
                }
                $crossSellProduct = $this->productRepository->get($link->getLinkedProductSku());
                $crossSellProducts[] = [
                    'product_id' => $crossSellProduct->getId(),
                    'product_name' => $crossSellProduct->getName(),
                    'product_url' => $crossSellProduct->getProductUrl(),
                    'product_image' => [
                        'src' => $this->getImageUrl($crossSellProduct),
                        'alt' => $crossSellProduct->getName(),
                    ],
                ];
                $i++;
            }
        }

        $result['cross_sell_products'] = $crossSellProducts;

        $this->logger->info('Cross Sell Products:', ['result' => $result]);

        return $result;
    }

    /**
     * @param \Magento\Catalog\Model\Product $product
     * @return string
     */
    private function getImageUrl(\Magento\Catalog\Model\Product $product): string
    {
        return $this->imageHelper->init($product, 'minicart_product_thumbnail')->getUrl();
    }
}
