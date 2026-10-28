<?php

use Spatie\WebhookClient\Jobs\ProcessWebhookJob;
use Wernersoderstrom\MockingbirdWebhookClient\MockingbirdWebhookClientServiceProvider;

function bootMockingbirdProvider(): void
{
    (new MockingbirdWebhookClientServiceProvider(app()))->packageBooted();
}

it('keeps existing webhook client configs', function () {
    $otherConfig = [
        'name' => 'other',
        'process_webhook_job' => ProcessWebhookJob::class,
    ];

    config()->set('webhook-client.configs', [$otherConfig]);

    bootMockingbirdProvider();

    expect(collect(config('webhook-client.configs'))->pluck('name')->all())
        ->toBe(['other', 'mockingbird']);
});

it('drops unconfigured placeholder configs', function () {
    // The spatie/laravel-webhook-client config file ships a "default" entry without a job class
    expect(collect(config('webhook-client.configs'))->pluck('name')->all())
        ->toBe(['mockingbird']);
});

it('does not override an app-defined mockingbird config', function () {
    $customConfig = [
        'name' => 'mockingbird',
        'signing_secret' => 'app-secret',
        'process_webhook_job' => ProcessWebhookJob::class,
    ];

    config()->set('webhook-client.configs', [$customConfig]);

    bootMockingbirdProvider();

    expect(config('webhook-client.configs'))->toBe([$customConfig]);
});
