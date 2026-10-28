<?php

use Wernersoderstrom\MockingbirdWebhookClient\Data\MockingbirdWebhookData;
use Wernersoderstrom\MockingbirdWebhookClient\Exceptions\InvalidMockingbirdWebhook;

function webhookPayload(string $subject): array
{
    return [
        'specversion' => '1.0',
        'type' => 'contact.changed.v1',
        'id' => '4e81512a-4f09-4c67-b9d1-b727e0a85d17',
        'subject' => $subject,
        'time' => '2026-09-23T10:12:38.0072104Z',
        'data' => [],
    ];
}

it('extracts the entity id from the subject', function (string $subject, string $entityId) {
    $data = MockingbirdWebhookData::fromPayload(webhookPayload($subject));

    expect($data->entityId)->toBe($entityId);
})->with([
    'uuid' => ['productid/e79f7e2e-e7b9-449c-85f1-cbc59e8a818f', 'e79f7e2e-e7b9-449c-85f1-cbc59e8a818f'],
    'uuid with print number' => ['productid/a20e7e91-e898-425e-a2af-e1f98cb53d2a/printnumber/2', 'a20e7e91-e898-425e-a2af-e1f98cb53d2a'],
    'numeric contact id' => ['contactId/77060', '77060'],
]);

it('throws when the subject has no valid entity id', function (string $subject) {
    MockingbirdWebhookData::fromPayload(webhookPayload($subject));
})->with([
    'non-numeric id' => ['contactId/abc'],
    'missing id' => ['contactId'],
    'numeric id deeper in path' => ['foo/bar/77060'],
])->throws(InvalidMockingbirdWebhook::class);

it('names the payload key of a missing field', function (string $key) {
    $payload = webhookPayload('contactId/74806');
    unset($payload[$key]);

    expect(fn () => MockingbirdWebhookData::fromPayload($payload))->toThrow(
        InvalidMockingbirdWebhook::class,
        sprintf('Mockingbird webhook is missing required field "%s".', $key)
    );
})->with(['type', 'specversion', 'subject', 'id', 'time']);

it('includes the invalid subject in the error message', function () {
    MockingbirdWebhookData::fromPayload(webhookPayload('contactId/abc'));
})->throws(
    InvalidMockingbirdWebhook::class,
    'Mockingbird webhook field "subject" must be of type "path containing a UUID or numeric id", got "contactId/abc".'
);

it('includes the invalid time in the error message', function () {
    MockingbirdWebhookData::fromPayload([...webhookPayload('contactId/74806'), 'time' => 'not-a-date']);
})->throws(
    InvalidMockingbirdWebhook::class,
    'Mockingbird webhook field "time" must be of type "ISO-8601 datetime", got "not-a-date".'
);

it('shows the type for non-string invalid values', function () {
    throw InvalidMockingbirdWebhook::invalidFieldType('data', 'object', 42);
})->throws(InvalidMockingbirdWebhook::class, 'Mockingbird webhook field "data" must be of type "object", got int.');
