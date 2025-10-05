<?php
namespace UserStory\Story22\Block\Adminhtml\Popup\Edit;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\Registry;

abstract class GenericButton
{
    protected $context;
    protected $registry;

    public function __construct(
        Context $context,
        Registry $registry
    )
    {
        $this->context = $context;
        $this->registry = $registry;
    }

    public function getUrl($route = '', $params = [])
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }

    public function getPopupId()
    {
        return $this->registry->registry('userstory_story22_popup') ? $this->registry->registry('userstory_story22_popup')->getId() : null;
    }
}
