<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Wernersoderstrom\MockingbirdWebhookClient\Contracts\MockingbirdWebhookEvent;
use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;

abstract class MockingbirdEvent implements MockingbirdWebhookEvent
{
    use Dispatchable;

    public function __construct(
        public readonly MockingbirdWebhookData $data
    ) {}

    public function webhook(): MockingbirdWebhookData
    {
        return $this->data;
    }
}
