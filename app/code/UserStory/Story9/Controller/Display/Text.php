<?php
namespace UserStory\Story9\Controller\Display;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Text implements HttpGetActionInterface
{
    // Define the full configuration path for easier maintenance
    private const XML_PATH_ENABLE = 'general/story9_config/enable';
    private const XML_PATH_TEXT = 'general/story9_config/text_to_display';

    protected ScopeConfigInterface $scopeConfig;
    protected RawFactory $resultRawFactory;

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        RawFactory $resultRawFactory
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->resultRawFactory = $resultRawFactory;
    }

    public function execute(): ResponseInterface
    {
        // 1. Get configuration values from the Store scope
        $isEnabled = (bool)$this->scopeConfig->getValue(
            self::XML_PATH_ENABLE, 
            ScopeInterface::SCOPE_STORE
        );
        $textToDisplay = $this->scopeConfig->getValue(
            self::XML_PATH_TEXT, 
            ScopeInterface::SCOPE_STORE
        );

        // 2. Implement conditional logic
        if ($isEnabled) {
            // Display the configured text if enabled
            $output = $textToDisplay 
                ? "<p style='font-size:20px; color:green;'>Config is ENABLED. Text: <strong>{$textToDisplay}</strong></p>" 
                : "<p style='font-size:20px; color:orange;'>Config is ENABLED, but the text field is empty.</p>";
        } else {
            // Display disabled message if not enabled
            $output = "<p style='font-size:20px; color:red;'>The custom configuration is DISABLED. Please enable it in Stores -> Configuration -> Story9 -> General.</p>";
        }

        // 3. Return the output as raw HTML content
        $resultRaw = $this->resultRawFactory->create();
        $resultRaw->setContents($output);
        return $resultRaw;
    }
}