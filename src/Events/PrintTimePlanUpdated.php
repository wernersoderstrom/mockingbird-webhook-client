<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

use InvalidArgumentException;
use Wernersoderstrom\MockingbirdWebhookClient\Concerns\HasGtin;

final class PrintTimePlanUpdated extends MockingbirdEvent
{
    use HasGtin;

    public function editionId(): string
    {
        return $this->data->entityId;
    }

    public function printNumber(): int
    {
        $subject = $this->data->payload['subject'] ?? null;

        if (! is_string($subject)) {
            throw new InvalidArgumentException(
                'Webhook subject is missing.'
            );
        }

        preg_match(
            '#/printnumber/(\d+)$#',
            $subject,
            $matches
        );

        if (! isset($matches[1])) {
            throw new InvalidArgumentException(
                sprintf(
                    'Unable to determine print number from subject "%s".',
                    $subject
                )
            );
        }

        return (int) $matches[1];
    }
}
