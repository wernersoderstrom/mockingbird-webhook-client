<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Jobs;

use Illuminate\Contracts\Events\Dispatcher;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;
use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;
use Wernersoderstrom\MockingbirdWebhookClient\Exceptions\InvalidMockingbirdWebhook;
use Wernersoderstrom\MockingbirdWebhookClient\Support\MockingbirdEventFactory;

final class ProcessMockingbirdWebhookJob extends ProcessWebhookJob
{
    public function handle(
        MockingbirdEventFactory $factory,
        Dispatcher $dispatcher,
    ): void {

        $payload = $this->webhookCall->payload;

        if (! is_array($payload)) {
            throw InvalidMockingbirdWebhook::invalidPayload('payload is empty');
        }

        $data = MockingbirdWebhookData::fromPayload($payload);

        $event = $factory->make($data);
        $dispatcher->dispatch($event);

    }
}
