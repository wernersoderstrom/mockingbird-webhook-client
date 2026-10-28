<?php

use Spatie\WebhookClient\Models\WebhookCall;
use Wernersoderstrom\MockingbirdWebhookClient\Exceptions\InvalidMockingbirdWebhook;
use Wernersoderstrom\MockingbirdWebhookClient\Jobs\ProcessMockingbirdWebhookJob;

it('throws when the stored webhook call has no payload', function () {
    $webhookCall = WebhookCall::create([
        'name' => 'mockingbird',
        'url' => '/webhooks/mockingbird',
        'payload' => null,
    ]);

    app()->call([new ProcessMockingbirdWebhookJob($webhookCall), 'handle']);
})->throws(InvalidMockingbirdWebhook::class, 'Invalid Mockingbird webhook payload: payload is empty.');
