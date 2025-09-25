<?php
namespace UserStory\Story2\Plugin;

class FooterPlugin
{
    // Change footer copyright
    public function afterGetCopyright(
        \Magento\Theme\Block\Html\Footer $subject,
        $result
    ) {
        return "© 2025 Rajtilak Pandey. All Rights Reserved.";
    }

    // Change welcome message
    public function afterGetWelcome(
        \Magento\Theme\Block\Html\Header $subject,
        $result
    ) {
        return "Welcome to Rajtilak’s Store!";
    }
}
