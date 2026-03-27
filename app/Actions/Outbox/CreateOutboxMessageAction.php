<?php

namespace App\Actions\Outbox;

use App\Models\OutboxMessage;
use Illuminate\Support\Carbon;

class CreateOutboxMessageAction
{
    public function execute(
        string $aggregateType,
        int $aggregateId,
        string $eventType,
        array $payload,
        ?Carbon $availableAt = null,
    ): OutboxMessage {
        return OutboxMessage::query()->create([
            'aggregate_type' => $aggregateType,
            'aggregate_id' => $aggregateId,
            'event_type' => $eventType,
            'payload' => $payload,
            'available_at' => $availableAt ?? now(),
        ]);
    }
}
