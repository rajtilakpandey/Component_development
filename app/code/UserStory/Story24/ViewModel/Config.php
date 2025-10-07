<?php
namespace UserStory\Story24\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config implements ArgumentInterface
{
    const XML_PATH_SALES_EMAIL = 'trans_email/ident_sales/email';
    const XML_PATH_PAYMENT_METHODS = 'payment';

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @return string
     */
    public function getSalesEmail()
    {
        return $this->scopeConfig->getValue(self::XML_PATH_SALES_EMAIL, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return array
     */
    public function getPaymentMethods()
    {
        return $this->scopeConfig->getValue(self::XML_PATH_PAYMENT_METHODS, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return array
     */
    public function getConfig()
    {
        return [
            'sales_email' => $this->getSalesEmail(),
            'payment_methods' => $this->getPaymentMethods()
        ];
    }
}
