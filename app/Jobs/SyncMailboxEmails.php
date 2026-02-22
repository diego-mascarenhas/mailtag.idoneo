<?php

namespace App\Jobs;

use App\Jobs\ClassifyEmail;
use App\Models\Mailbox;
use App\Services\Imap\MailboxConnectionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Webklex\PHPIMAP\Exceptions\ConnectionFailedException;

class SyncMailboxEmails implements ShouldQueue
{
    use Queueable;

    /**
     * Max number of unclassified emails to queue for classification after sync.
     */
    public const CLASSIFY_BATCH_SIZE = 100;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Mailbox $mailbox,
        public ?int $limit = null
    ) {}

    /**
     * Execute the job.
     */
    public function handle(MailboxConnectionService $service): void
    {
        try {
            $service->syncMessages($this->mailbox, $this->limit);
        } catch (ConnectionFailedException $e) {
            report($e);
            throw $e;
        }

        $this->queueUnclassifiedForClassification();
    }

    /**
     * Dispatch ClassifyEmail for unclassified emails in this mailbox (up to batch size).
     */
    protected function queueUnclassifiedForClassification(): void
    {
        $this->mailbox->emails()
            ->whereDoesntHave('classifications')
            ->orderByDesc('message_date')
            ->limit(self::CLASSIFY_BATCH_SIZE)
            ->get()
            ->each(fn ($email) => ClassifyEmail::dispatch($email));
    }
}
