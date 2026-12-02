<?php

use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;
use Wernersoderstrom\MockingbirdWebhookClient\Events\AssetUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\ContactUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\DistributionRulesUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionContributorsUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionPriceUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionTextsUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\PrintTimePlanUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\PurchaseOrderUpdated;

it('edition event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.changed.v1',
        specVersion: '1.0',
        entityId: 'e79f7e2e-e7b9-449c-85f1-cbc59e8a818f',
        deliveryId: '4e81512a-4f09-4c67-b9d1-b727e0a85d17',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new EditionUpdated($data);

    expect($event->editionId())->toBe('e79f7e2e-e7b9-449c-85f1-cbc59e8a818f');

    expect($event->webhook())
        ->toBe($data);
});

it('contact event returns the contact id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'contact.changed.v1',
        specVersion: '1.0',
        entityId: '77060',
        deliveryId: '4e81512a-4f09-4c67-b9d1-b727e0a85d17',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new ContactUpdated($data);

    expect($event->contactId())->toBe('77060');

    expect($event->webhook())
        ->toBe($data);
});

it('asset event returns the asset id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'asset.changed.v1',
        specVersion: '1.0',
        entityId: 'df3de068-1e81-48ed-9708-e6c211d16fde',
        deliveryId: '26f5731c-1398-49de-9f2f-ad013ae9ed8b',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new AssetUpdated($data);

    expect($event->assetId())->toBe('df3de068-1e81-48ed-9708-e6c211d16fde');

    expect($event->webhook())
        ->toBe($data);
});

it('edition contributors event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.contributors.changed.v1',
        specVersion: '1.0',
        entityId: 'b934c51d-a6cf-4f76-a14f-08df15788b53',
        deliveryId: '50a8cca2-8e3a-40de-b0e8-a102ca544844',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new EditionContributorsUpdated($data);

    expect($event->editionId())->toBe('b934c51d-a6cf-4f76-a14f-08df15788b53');

    expect($event->webhook())
        ->toBe($data);
});

it('distribution rules event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'distributionrules.changed.v1',
        specVersion: '1.0',
        entityId: 'f27ce5c3-4ccf-4687-868f-c209fab4768e',
        deliveryId: '0587efa5-1123-46bf-9d5a-d2ca04893f26',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new DistributionRulesUpdated($data);

    expect($event->editionId())->toBe('f27ce5c3-4ccf-4687-868f-c209fab4768e');

    expect($event->webhook())
        ->toBe($data);
});

it('edition price event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.price.changed.v1',
        specVersion: '1.0',
        entityId: '713cf580-2e29-4877-829b-76fc4636c649',
        deliveryId: '7fdfaa2a-87ec-4ac1-afb9-9ddbaad2aca9',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new EditionPriceUpdated($data);

    expect($event->editionId())->toBe('713cf580-2e29-4877-829b-76fc4636c649');

    expect($event->webhook())
        ->toBe($data);
});

it('edition texts event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.texts.changed.v1',
        specVersion: '1.0',
        entityId: '63a4b719-efc6-46f5-a6ce-08de8a5150d4',
        deliveryId: '5c246117-f3ce-485b-8d9e-19880add7482',
        occurredAt: now()->toImmutable(),
        payload: [],
    );

    $event = new EditionTextsUpdated($data);

    expect($event->editionId())->toBe('63a4b719-efc6-46f5-a6ce-08de8a5150d4');

    expect($event->webhook())
        ->toBe($data);
});

it('print time plan event returns the edition id', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.timeplan.changed.v1',
        specVersion: '1.0',
        entityId: 'a20e7e91-e898-425e-a2af-e1f98cb53d2a',
        deliveryId: '5c246117-f3ce-485b-8d9e-19880add7482',
        occurredAt: now()->toImmutable(),
        payload: [
            'subject' => 'productid/a20e7e91-e898-425e-a2af-e1f98cb53d2a/printnumber/2',
        ],
    );

    $event = new PrintTimePlanUpdated($data);

    expect($event->editionId())->toBe('a20e7e91-e898-425e-a2af-e1f98cb53d2a');
    expect($event->printNumber())->toBe(2);

    expect($event->webhook())
        ->toBe($data);
});

it('returns the edition gtin if exists', function () {
    $data = new MockingbirdWebhookData(
        eventType: 'product.changed.v1',
        specVersion: '1.0',
        entityId: 'e79f7e2e-e7b9-449c-85f1-cbc59e8a818f',
        deliveryId: '4e81512a-4f09-4c67-b9d1-b727e0a85d17',
        occurredAt: now()->toImmutable(),
        payload: ['data' => ['Ean' => '9789524033480']],
    );

    $event = new EditionUpdated($data);

    expect($event->editionId())->toBe('e79f7e2e-e7b9-449c-85f1-cbc59e8a818f');
    expect($event->gtin())->toBeInt()->toBe(9789524033480);

    expect($event->webhook())
        ->toBe($data);
});

it('purchase order event returns the purchase order id, gtin and print number', function () {
    $data = MockingbirdWebhookData::fromPayload([
        'specversion' => '1.0',
        'type' => 'purchaseorder.changed.v1',
        'id' => '482b308a-56eb-49ae-8630-82803fd60a7c',
        'subject' => 'purchaseorderid/8a4cfec2-b221-4ff9-be01-10388c4e51fe',
        'time' => '2026-12-02T10:50:04.4645574Z',
        'data' => [
            'Product' => [
                'Id' => 'c1b4a981-8b4e-43b6-f760-08deaea4e757',
                'Ean' => '9789510534434',
            ],
            'PrintNumber' => 1,
        ],
    ]);

    $event = new PurchaseOrderUpdated($data);

    expect($event->purchaseOrderId())->toBe('8a4cfec2-b221-4ff9-be01-10388c4e51fe');
    expect($event->gtin())->toBe(9789510534434);
    expect($event->printNumber())->toBe(1);

    expect($event->webhook())
        ->toBe($data);
});

it('purchase order event returns null gtin and print number when missing', function () {
    $event = new PurchaseOrderUpdated(new MockingbirdWebhookData(
        eventType: 'purchaseorder.changed.v1',
        specVersion: '1.0',
        entityId: '8a4cfec2-b221-4ff9-be01-10388c4e51fe',
        deliveryId: '482b308a-56eb-49ae-8630-82803fd60a7c',
        occurredAt: now()->toImmutable(),
        payload: ['data' => ['Product' => ['Ean' => null]]],
    ));

    expect($event->gtin())->toBeNull();
    expect($event->printNumber())->toBeNull();
});
