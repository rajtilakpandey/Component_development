<?php
namespace UserStory\Story18\Plugin;

use Magento\Quote\Model\Quote\Item\ToOrderItem;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Magento\Sales\Model\Order\Item as OrderItem;

class QuoteItemAdjuster
{
    const ADJUSTMENT_AMOUNT = 1.79;

    /**
     * After plugin on convert to adjust price fields on the final Order Item.
     * * @param ToOrderItem $subject
     * @param OrderItem $orderItem
     * @param QuoteItem $quoteItem
     * @return OrderItem
     */
    public function afterConvert(
        ToOrderItem $subject,
        OrderItem $orderItem,
        QuoteItem $quoteItem
    ) {
        $adjustment = self::ADJUSTMENT_AMOUNT;

        // Apply adjustment to the base product price fields
        $orderItem->setPrice($orderItem->getPrice() + $adjustment);
        $orderItem->setBasePrice($orderItem->getBasePrice() + $adjustment);

        // Apply adjustment to the row total fields (price * qty)
        $orderItem->setRowTotal($orderItem->getRowTotal() + ($adjustment * $orderItem->getQtyOrdered()));
        $orderItem->setBaseRowTotal($orderItem->getBaseRowTotal() + ($adjustment * $orderItem->getQtyOrdered()));

        // Also update the price stored on the quote item itself (for cart display consistency)
        $quoteItem->setPrice($quoteItem->getPrice() + $adjustment);
        $quoteItem->setBasePrice($quoteItem->getBasePrice() + $adjustment);
        
        // Note: For advanced setups involving configurable products or custom options, 
        // additional plugins on PriceToQuoteItem and TotalCollector may be necessary.

        return $orderItem;
    }
}