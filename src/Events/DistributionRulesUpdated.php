<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

use Wernersoderstrom\MockingbirdWebhookClient\Concerns\HasGtin;

final class DistributionRulesUpdated extends MockingbirdEvent
{
    use HasGtin;

    public function editionId(): string
    {
        return $this->data->entityId;
    }
}
