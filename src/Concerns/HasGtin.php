<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Concerns;

trait HasGtin
{
    public function gtin(): ?int
    {
        $ean = $this->webhook()->payload['data']['Ean'] ?? null;

        if (! is_string($ean) && ! is_int($ean)) {
            return null;
        }

        // Return GTIN only if it consists of digits
        if (! ctype_digit((string) $ean)) {
            return null;
        }

        return (int) $ean;
    }
}
