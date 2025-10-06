<?php
namespace Debugging\AddToCart\Controller\Cart;

class Add extends \Magento\Checkout\Controller\Cart\Add
{
    public function execute()
    {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/addtocart.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);

        $logger->info('Add to cart execute method started');

        if (!$this->_formKeyValidator->validate($this->getRequest())) {
            $logger->info('Form key validation failed');
            $this->messageManager->addErrorMessage(
                __('Your session has expired')
            );
            return $this->resultRedirectFactory->create()->setPath('*/*/');
        }

        $params = $this->getRequest()->getParams();
        $logger->info('Params: ' . json_encode($params));

        try {
            if (isset($params['qty'])) {
                $filter = new \Magento\Framework\Filter\LocalizedToNormalized(
                    ['locale' => $this->_objectManager->get(\Magento\Framework\Locale\ResolverInterface::class)->getLocale()]
                );
                $params['qty'] = $this->quantityProcessor->prepareQuantity($params['qty']);
                $params['qty'] = $filter->filter($params['qty']);
            }

            $product = $this->_initProduct();
            $logger->info('Product: ' . ($product ? $product->getId() : 'null'));

            $related = $this->getRequest()->getParam('related_product');

            /** Check product availability */
            if (!$product) {
                $logger->info('Product not available');
                return $this->goBack();
            }

            $this->cart->addProduct($product, $params);
            $logger->info('Product added to cart');

            $related = $this->getRequest()->getParam('related_product');
            if (!empty($related)) {
                $this->cart->addProductsByIds(explode(',', $related));
            }

            $this->cart->save();
            $logger->info('Cart saved');

            /**
             * @todo remove wishlist observer \Magento\Wishlist\Observer\AddToCart
             */
            $this->_eventManager->dispatch(
                'checkout_cart_add_product_complete',
                ['product' => $product, 'request' => $this->getRequest(), 'response' => $this->getResponse()]
            );

            if (!$this->_checkoutSession->getNoCartRedirect(true)) {
                if ($this->shouldRedirectToCart()) {
                    $message = __(
                        'You added %1 to your shopping cart.',
                        $product->getName()
                    );
                    $this->messageManager->addSuccessMessage($message);
                }
                return $this->goBack(null, $product);
            }
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $logger->info('LocalizedException: ' . $e->getMessage());
            if ($this->_checkoutSession->getUseNotice(true)) {
                $this->messageManager->addNoticeMessage(
                    $this->_objectManager->get(\Magento\Framework\Escaper::class)->escapeHtml($e->getMessage())
                );
            } else {
                $messages = array_unique(explode("\n", $e->getMessage()));
                foreach ($messages as $message) {
                    $this->messageManager->addErrorMessage(
                        $this->_objectManager->get(\Magento\Framework\Escaper::class)->escapeHtml($message)
                    );
                }
            }

            $url = $this->_checkoutSession->getRedirectUrl(true);

            if (!$url) {
                $url = $this->_redirect->getRedirectUrl($this->getCartUrl());
            }

            return $this->goBack($url);
        } catch (\Exception $e) {
            $logger->info('Exception: ' . $e->getMessage());
            $this->messageManager->addExceptionMessage(
                $e,
                __('We can\'t add this item to your shopping cart right now.')
            );
            $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
            return $this->goBack();
        }
        $logger->info('Add to cart execute method finished');
    }
}
