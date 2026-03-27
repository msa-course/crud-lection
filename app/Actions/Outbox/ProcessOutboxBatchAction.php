<?php

namespace App\Actions\Outbox;

use App\Models\OutboxMessage;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProcessOutboxBatchAction
{
    public function __construct(
        private readonly PublishOutboxMessageAction $publishOutboxMessageAction,
    ) {
    }

    public function execute(int $limit = 100): int
    {
        $processedCount = 0;

        $ids = OutboxMessage::query()
            ->whereNull('processed_at')
            ->where(function ($query): void {
                $query
                    ->whereNull('available_at')
                    ->orWhere('available_at', '<=', now());
            })
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id');

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, &$processedCount): void {
                $message = OutboxMessage::query()
                    ->whereKey($id)
                    ->whereNull('processed_at')
                    ->lockForUpdate()
                    ->first();

                if (! $message) {
                    return;
                }

                try {
                    $this->publishOutboxMessageAction->execute($message);

                    $message->forceFill([
                        'processed_at' => now(),
                        'attempts' => $message->attempts + 1,
                        'last_error' => null,
                    ])->save();

                    $processedCount++;
                } catch (Throwable $exception) {
                    $message->forceFill([
                        'attempts' => $message->attempts + 1,
                        'last_error' => $exception->getMessage(),
                    ])->save();
                }
            });
        }

        return $processedCount;
    }
}
