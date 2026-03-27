<?php

namespace App\Console\Commands;

use App\Actions\Outbox\ProcessOutboxBatchAction;
use Illuminate\Console\Command;

class ProcessOutboxCommand extends Command
{
    protected $signature = 'outbox:process {--limit=100 : Maximum number of outbox rows to process}';

    protected $description = 'Process pending outbox messages and publish them';

    public function __construct(
        private readonly ProcessOutboxBatchAction $processOutboxBatchAction,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $processed = $this->processOutboxBatchAction->execute($limit > 0 ? $limit : 100);

        $this->info("Processed outbox messages: {$processed}");

        return self::SUCCESS;
    }
}
