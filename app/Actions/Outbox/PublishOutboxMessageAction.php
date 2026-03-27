<?php

namespace App\Actions\Outbox;

use App\Models\OutboxMessage;
use Illuminate\Support\Facades\Log;

class PublishOutboxMessageAction
{
    public function execute(OutboxMessage $message): void
    {
        // Demo publisher: instead of external broker, write to logs.
        Log::info('Outbox message published', [
            'outbox_id' => $message->id,
            'aggregate_type' => $message->aggregate_type,
            'aggregate_id' => $message->aggregate_id,
            'event_type' => $message->event_type,
            'payload' => $message->payload,
        ]);
    }
}
