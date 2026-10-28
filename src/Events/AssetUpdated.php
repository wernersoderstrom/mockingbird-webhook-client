<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

final class AssetUpdated extends MockingbirdEvent
{
    public function assetId(): string
    {
        return $this->data->entityId;
    }
}
