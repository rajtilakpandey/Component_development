<?php
namespace UserStory\Story25\Plugin\Block\Product\View;

class GalleryPlugin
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
        // Call the original getOptions method
        $result = $proceed();

        // The result is a JSON string, so we decode it
        $options = json_decode($result, true);

        // Set the spin parameter to 'scroll'
        if (isset($options['product'])) {
            $options['product']['spin'] = 'scroll';
            // Set a static icon URL
            $options['product']['icon'] = $subject->getViewFileUrl('UserStory_Story25::images/static_360_thumbnail.jpg');
        }

        // Re-encode the options back to a JSON string
        return json_encode($options);
    }
}
