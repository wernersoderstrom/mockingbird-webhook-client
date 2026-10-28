<?php

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\Models\WebhookCall;
use Wernersoderstrom\MockingbirdWebhookClient\Contracts\MockingbirdWebhookEvent;
use Wernersoderstrom\MockingbirdWebhookClient\Support\MockingbirdEventFactory;

it('acknowledges but ignores unsupported event types', function () {
    config()->set('queue.default', 'sync');
    Event::fake();
    Log::spy();

    $response = $this->postJson('/webhooks/mockingbird', [
        'specversion' => '1.0',
        'type' => 'seriestree.changed.v1',
        'id' => '0b6f3c1e-2a4d-4e8f-9c7b-5d1a2e3f4a5b',
        'subject' => 'seriesid/0d93d4af-d21c-42e3-52c6-08df17ea54a3',
        'time' => '2026-10-28T11:39:56.3707654Z',
        'data' => [],
    ]);

    $response->assertSuccessful();

    expect(WebhookCall::query()->count())->toBe(0);
    Event::assertNotDispatched(fn (MockingbirdWebhookEvent $event): bool => true);
    Log::shouldHaveReceived('debug')
        ->withArgs(fn (string $message, array $context): bool => $context['type'] === 'seriestree.changed.v1')
        ->once();
});

it('stores payloads without an event type so they fail visibly', function () {
    config()->set('queue.default', 'sync');

    $this->postJson('/webhooks/mockingbird', ['id' => 'no-type']);

    expect(WebhookCall::query()->sole()->exception)->not->toBeNull();
});

it('reports which event types are supported', function () {
    $factory = app(MockingbirdEventFactory::class);

    expect($factory->supports('product.changed.v1'))->toBeTrue();
    expect($factory->supports('seriestree.changed.v1'))->toBeFalse();
});
