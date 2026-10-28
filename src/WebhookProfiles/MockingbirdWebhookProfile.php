<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\WebhookProfiles;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;
use Wernersoderstrom\MockingbirdWebhookClient\Support\MockingbirdEventFactory;

final class MockingbirdWebhookProfile implements WebhookProfile
{
    public function __construct(private readonly MockingbirdEventFactory $factory) {}

    public function shouldProcess(Request $request): bool
    {
        $eventType = $request->input('type');

        // Let invalid payloads through so they are stored and fail visibly in the job
        if (! is_string($eventType)) {
            return true;
        }

        if ($this->factory->supports($eventType)) {
            return true;
        }

        // Unmapped event types are acknowledged but not stored or processed
        Log::debug('Ignoring unsupported Mockingbird webhook event type.', [
            'type' => $eventType,
            'id' => $request->input('id'),
        ]);

        return false;
    }
}
