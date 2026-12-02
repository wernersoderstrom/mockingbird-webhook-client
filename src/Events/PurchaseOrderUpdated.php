<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

final class PurchaseOrderUpdated extends MockingbirdEvent
{
    public function purchaseOrderId(): string
    {
        return $this->data->entityId;
    }

    /**
     * GTIN of the product the purchase order is for
     */
    public function gtin(): ?int
    {
        $ean = $this->webhook()->payload['data']['Product']['Ean'] ?? null;

        if (! is_string($ean) && ! is_int($ean)) {
            return null;
        }

        // Return GTIN only if it consists of digits
        if (! ctype_digit((string) $ean)) {
            return null;
        }

        return (int) $ean;
    }

    public function printNumber(): ?int
    {
        $printNumber = $this->webhook()->payload['data']['PrintNumber'] ?? null;

        return is_int($printNumber) ? $printNumber : null;
    }
}
