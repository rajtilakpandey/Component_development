<?php
namespace UserStory\Story21\Plugin;

use Magento\Framework\App\RequestInterface;

class Review
{
    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @param RequestInterface $request
     */
    public function __construct(
        RequestInterface $request
    ) {
        $this->request = $request;
    }

    /**
     * @param \Magento\Review\Block\Product\Review $subject
     * @param string $result
     * @return string
     */
    public function afterToHtml(\Magento\Review\Block\Product\Review $subject, $result)
    {
        if (!$this->request->getParam('affiliate')) {
            return '';
        }
        return $result;
    }
}
