<?php
namespace UserStory\Story2\Plugin;

class BreadcrumbsPlugin
{
    public function beforeAddCrumb(
    \Magento\Theme\Block\Html\Breadcrumbs $subject,
    $crumbName,
    $crumbInfo
) {
    if (isset($crumbInfo['label'])) {
        $crumbInfo['label'] = "Hummingbird " . $crumbInfo['label'];
    }
    return [$crumbName, $crumbInfo];
}

}
