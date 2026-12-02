[![Latest Version on Packagist](https://img.shields.io/packagist/v/wernersoderstrom/mockingbird-webhook-client.svg?style=flat-square)](https://packagist.org/packages/wernersoderstrom/mockingbird-webhook-client)
[![run-tests](https://github.com/wernersoderstrom/mockingbird-webhook-client/actions/workflows/run-tests.yml/badge.svg)](https://github.com/wernersoderstrom/mockingbird-webhook-client/actions/workflows/run-tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/wernersoderstrom/mockingbird-webhook-client.svg?style=flat-square)](https://packagist.org/packages/wernersoderstrom/mockingbird-webhook-client)

# Mockingbird Webhook Client

This package receives Mockingbird webhooks and convert them into strongly typed Laravel events. Applications consume normal Laravel events and do not need to interact with raw webhook requests.

The package is built on top of `spatie/laravel-webhook-client` and provides:

- Webhook endpoint registration
- Payload parsing
- Event mapping
- Laravel event dispatching

---

# Installation

```bash
composer require wernersoderstrom/mockingbird-webhook-client
php artisan vendor:publish --tag="webhook-client-migrations"
php artisan migrate
```
You should schedule the model:prune Artisan command in your application's routes/console.php to clean up older than 30 days old entries from the webhook_calls table.

```php
use Illuminate\Support\Facades\Schedule;
use Spatie\WebhookClient\Models\WebhookCall;

Schedule::command('model:prune', [
    '--model' => [WebhookCall::class],
])->daily();
```
---

# Workflow

The package processes webhooks using the following flow:

```text
Mockingbird
    ▼
POST /webhooks/mockingbird
    ▼
Spatie Webhook Controller
    ▼
WebhookCall persisted
    ▼
ProcessMockingbirdWebhookJob
    ▼
MockingbirdWebhookData DTO
    ▼
MockingbirdEventFactory
    ▼
Laravel Event
    ▼
Application Event Listener
```

---

# Supported Event Types

Mockingbird event types are mapped to Laravel events.

- AssetUpdated
- EditionUpdated
- ContactUpdated
- EditionContributorsUpdated
- EditionPriceUpdated
- EditionTextsUpdated
- PrintTimePlanUpdated
- PurchaseOrderUpdated

---

# Webhook Endpoint

The package automatically registers:

```text
POST /webhooks/mockingbird
```

Incoming requests are validated, stored and processed asynchronously.

---
# Example usage

```php
<?php

namespace App\Providers;

use App\Listeners\UpdateOnixMessage;
use App\Listeners\SyncContributorData;
use App\Listeners\UpdateMetadataInExternalAssetManagement;
use Wernersoderstrom\MockingbirdWebhookClient\Events\AssetUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionContributorsUpdated;
use Wernersoderstrom\MockingbirdWebhookClient\Events\EditionUpdated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [

        EditionUpdated::class => [
            UpdateOnixMessage::class,
        ],

        EditionContributorsUpdated::class => [
            SyncContributorData::class,
        ],

        AssetUpdated::class => [
            UpdateMetadataInExternalAssetManagement::class,
        ],
    ];
}
```
---

# Data Transfer Object

Every webhook is converted into a `MockingbirdWebhookData` DTO.

```php
final readonly class MockingbirdWebhookData
{
    public string $eventType;
    public string $specVersion;
    public string $entityId;
    public string $deliveryId;
    public CarbonImmutable $occurredAt;
    public array $payload
}
```
## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Lasse Lehtinen](https://github.com/lasselehtinen)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
