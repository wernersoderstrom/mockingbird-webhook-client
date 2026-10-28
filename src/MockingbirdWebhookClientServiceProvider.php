<?php

namespace Wernersoderstrom\MockingbirdWebhookClient;

use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Spatie\WebhookClient\Models\WebhookCall;
use Spatie\WebhookClient\WebhookProfile\ProcessEverythingWebhookProfile;
use Spatie\WebhookClient\WebhookResponse\DefaultRespondsTo;
use Wernersoderstrom\MockingbirdWebhookClient\Jobs\ProcessMockingbirdWebhookJob;
use Wernersoderstrom\MockingbirdWebhookClient\SignatureValidators\NoSignatureValidator;

class MockingbirdWebhookClientServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package->name('mockingbird-webhook-client');
    }

    public function packageBooted(): void
    {
        $this->registerWebhookConfiguration();
        $this->registerWebhookRoute();
    }

    private function registerWebhookConfiguration(): void
    {
        // Drop unconfigured entries, such as Spatie's placeholder "default" config,
        // because Spatie validates every config on each request and they would throw
        $configs = collect(config('webhook-client.configs', []))
            ->filter(fn (array $config): bool => ! empty($config['process_webhook_job']))
            ->values()
            ->all();

        // Respect an app-defined "mockingbird" config instead of overriding it
        if (collect($configs)->contains('name', 'mockingbird')) {
            config()->set('webhook-client.configs', $configs);

            return;
        }

        $configs[] = [
            'name' => 'mockingbird',
            'signing_secret' => '',
            'signature_header_name' => 'X-Mockingbird-Signature',
            'signature_validator' => NoSignatureValidator::class,
            'webhook_profile' => ProcessEverythingWebhookProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => [],
            'store_attachments' => false,
            'process_webhook_job' => ProcessMockingbirdWebhookJob::class,
        ];

        config()->set('webhook-client.configs', $configs);
    }

    private function registerWebhookRoute(): void
    {
        Route::webhooks('webhooks/mockingbird', 'mockingbird');
    }
}
