<?php
/**
 * Copyright 2024 Adobe
 * All Rights Reserved.
 */
namespace UserStory\Story9\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

class Story9 implements ArgumentInterface
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    public function isEnabled()
    {
        return $this->scopeConfig->isSetFlag(
            'us9_general/general_config/enable',
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get display text from configuration
     *
     * @return string
     */
    public function getDisplayTextConfig()
    {
        return $this->scopeConfig->getValue(
            'us9_general/general_config/display_text',
            ScopeInterface::SCOPE_STORE
        );
    }
}
