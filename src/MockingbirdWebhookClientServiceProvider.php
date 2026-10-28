<?php

namespace Wernersoderstrom\MockingbirdWebhookClient;

use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Spatie\WebhookClient\Models\WebhookCall;
use Spatie\WebhookClient\WebhookResponse\DefaultRespondsTo;
use Wernersoderstrom\MockingbirdWebhookClient\Jobs\ProcessMockingbirdWebhookJob;
use Wernersoderstrom\MockingbirdWebhookClient\SignatureValidators\NoSignatureValidator;
use Wernersoderstrom\MockingbirdWebhookClient\WebhookProfiles\MockingbirdWebhookProfile;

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
        $configs = config('webhook-client.configs', []);

        if (! is_array($configs)) {
            $configs = [];
        }

        // Drop unconfigured entries, such as Spatie's placeholder "default" config,
        // because Spatie validates every config on each request and they would throw
        $configs = array_values(array_filter(
            $configs,
            fn (mixed $config): bool => is_array($config) && ! empty($config['process_webhook_job'])
        ));

        // Respect an app-defined "mockingbird" config instead of overriding it
        if (in_array('mockingbird', array_column($configs, 'name'), true)) {
            config()->set('webhook-client.configs', $configs);

            return;
        }

        $configs[] = [
            'name' => 'mockingbird',
            'signing_secret' => '',
            'signature_header_name' => 'X-Mockingbird-Signature',
            'signature_validator' => NoSignatureValidator::class,
            'webhook_profile' => MockingbirdWebhookProfile::class,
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
