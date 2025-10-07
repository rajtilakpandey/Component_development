<?php
namespace Custom\Magic360\Plugin;

class GalleryOptionsPlugin
{
    /**
     * Change the spin parameter to 'scroll'
     *
     * @param \MagicToolbox\Magic360\Block\Product\View\Gallery $subject
     * @param \Closure $proceed
     * @return string
     */
    public function aroundGetOptions(\MagicToolbox\Magic360\Block\Product\View\Gallery $subject, \Closure $proceed)
    {
        $result = $proceed();
        $options = json_decode($result, true);

        if (isset($options['product'])) {
            $options['product']['spin'] = 'scroll';
        }

        return json_encode($options);
    }
}
