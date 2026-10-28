<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Wernersoderstrom\MockingbirdWebhookClient\Concerns\HasGtin;
use Wernersoderstrom\MockingbirdWebhookClient\Contracts\MockingbirdWebhookEvent;
use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;

final class EditionContributorsUpdated implements MockingbirdWebhookEvent
{
    use Dispatchable;
    use HasGtin;
    use SerializesModels;

    public function __construct(
        public readonly MockingbirdWebhookData $data
    ) {}

    public function webhook(): MockingbirdWebhookData
    {
        return $this->data;
    }

    public function editionId(): string
    {
        return basename($this->data->entityId);
    }
}
