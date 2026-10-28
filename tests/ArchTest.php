<?php

use Wernersoderstrom\MockingbirdWebhookClient\Events\MockingbirdEvent;

arch('events extend the base event')
    ->expect('Wernersoderstrom\MockingbirdWebhookClient\Events')
    ->classes()
    ->toExtend(MockingbirdEvent::class)
    ->toBeFinal()
    ->ignoring(MockingbirdEvent::class);
