<?php

namespace Wernersoderstrom\MockingbirdWebhookClient\Events;

final class ContactUpdated extends MockingbirdEvent
{
    public function contactId(): string
    {
        return $this->data->entityId;
    }
}
