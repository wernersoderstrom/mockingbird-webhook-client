<?php

declare(strict_types=1);

namespace Wernersoderstrom\MockingbirdWebhookClient\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Wernersoderstrom\MockingbirdWebhookClient\Exceptions\InvalidMockingbirdWebhook;

final readonly class MockingbirdWebhookData
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public string $eventType,
        public string $specVersion,
        public string $entityId,
        public string $deliveryId,
        public CarbonImmutable $occurredAt,
        public array $payload,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): self
    {
        $eventType = $payload['type'] ?? null;
        $specVersion = $payload['specversion'] ?? null;
        $subject = $payload['subject'] ?? null;
        $deliveryId = $payload['id'] ?? null;
        $occurredAt = $payload['time'] ?? null;

        if (! is_string($eventType) || $eventType === '') {
            throw InvalidMockingbirdWebhook::missingField('eventType');
        }

        if (! is_string($specVersion) || $specVersion === '') {
            throw InvalidMockingbirdWebhook::missingField('specVersion');
        }

        if (! is_string($subject) || $subject === '') {
            throw InvalidMockingbirdWebhook::missingField('subject');
        }

        $entityId = self::extractEntityId($subject);

        if (! is_string($deliveryId) || $deliveryId === '') {
            throw InvalidMockingbirdWebhook::missingField('deliveryId');
        }

        if (! is_string($occurredAt) || $occurredAt === '') {
            throw InvalidMockingbirdWebhook::missingField('occurredAt');
        }

        try {
            $occurredAt = CarbonImmutable::parse($occurredAt);
        } catch (\Throwable) {
            throw InvalidMockingbirdWebhook::invalidFieldType(
                'occurredAt',
                'ISO-8601 datetime',
                $occurredAt
            );
        }

        return new self(
            eventType: $eventType,
            specVersion: $specVersion,
            entityId: $entityId,
            deliveryId: $deliveryId,
            occurredAt: $occurredAt,
            payload: $payload,
        );
    }

    private static function extractEntityId(string $subject): string
    {
        $segments = explode(
            '/',
            trim($subject, '/')
        );

        foreach ($segments as $segment) {
            if (Str::isUuid($segment)) {
                return $segment;
            }
        }

        // Some entities, such as contacts, use numeric ids (e.g. "contactId/77060")
        if (count($segments) === 2 && ctype_digit($segments[1])) {
            return $segments[1];
        }

        throw InvalidMockingbirdWebhook::invalidFieldType(
            'subject',
            'path containing a UUID or numeric id',
            $subject
        );
    }
}
