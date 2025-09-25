<?php
namespace UserStory\Story4\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\UrlRewrite\Model\UrlRewriteFactory;
use Magento\Store\Model\StoreManagerInterface;

class AddContactUrlRewrite implements DataPatchInterface
{
    private $urlRewriteFactory;
    private $storeManager;

    public function __construct(UrlRewriteFactory $urlRewriteFactory, StoreManagerInterface $storeManager)
    {
        $this->urlRewriteFactory = $urlRewriteFactory;
        $this->storeManager = $storeManager;
    }

    public function apply()
    {
        $storeId = $this->storeManager->getDefaultStoreView()->getId();

        $requestPath = 'contactuspage.html';
        $targetPath = 'contact/index/index';

        $urlRewrite = $this->urlRewriteFactory->create();
        $urlRewrite->setStoreId($storeId)
            ->setIsSystem(0)
            ->setIdPath('userstory_story4_contact_us_' . $storeId)
            ->setRequestPath($requestPath)
            ->setTargetPath($targetPath)
            ->setRedirectType(0);

        try {
            $urlRewrite->save();
        } catch (\Exception $e) {
        }
    }

    public static function getDependencies() { return []; }
    public function getAliases() { return []; }
}