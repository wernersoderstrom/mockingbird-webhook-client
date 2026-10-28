<?php

use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;
use Wernersoderstrom\MockingbirdWebhookClient\Events\DistributionRulesUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionContributorsUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionPriceUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionTextsUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\PrintTimePlanUpdated;

dataset('edition events', [
    EditionUpdated::class,
    EditionContributorsUpdated::class,
    EditionPriceUpdated::class,
    EditionTextsUpdated::class,
    PrintTimePlanUpdated::class,
    DistributionRulesUpdated::class,
]);

dataset('gtin payloads', [
    'string ean' => [['data' => ['Ean' => '9789524033480']], 9789524033480],
    'integer ean' => [['data' => ['Ean' => 9789524033480]], 9789524033480],
    'missing data' => [[], null],
    'missing ean' => [['data' => []], null],
    'null ean' => [['data' => ['Ean' => null]], null],
    'empty ean' => [['data' => ['Ean' => '']], null],
    'non-numeric ean' => [['data' => ['Ean' => 'abc']], null],
]);

it('returns the gtin from the payload', function (string $eventClass, array $payload, ?int $expected) {
    $event = new $eventClass(new MockingbirdWebhookData(
        eventType: 'product.changed.v1',
        specVersion: '1.0',
        entityId: 'e79f7e2e-e7b9-449c-85f1-cbc59e8a818f',
        deliveryId: '4e81512a-4f09-4c67-b9d1-b727e0a85d17',
        occurredAt: now()->toImmutable(),
        payload: $payload,
    ));

    expect($event->gtin())->toBe($expected);
})->with('edition events')->with('gtin payloads');
