<?php
namespace UserStory\Story6\Plugin;

use Magento\Catalog\Block\Product\View\Description as Subject;

class ProductDescriptionPlugin
{
    public function afterToHtml(Subject $subject, $result)
{
    return '<div class="custom-description">Sample Description</div>';
}


}
