<?php
namespace UserStory\Story6\Block;

use Magento\Framework\View\Element\Template;

class CustomBlock extends Template
{
    protected function _toHtml(): string
    {
        return parent::_toHtml(); 
    }

    protected function _afterToHtml($html): string
    {
        return $html . '<div class="custom-block-after">This is _afterToHtml()</div>';
    }
}
