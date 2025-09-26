<?php
namespace UserStory\Story7\Block;

class Message extends \Magento\Framework\View\Element\Template
{
    public function _afterToHtml($html)
    {
        return $html . '<p>This is an additional message from the _afterToHtml() method.</p>';
    }
}
