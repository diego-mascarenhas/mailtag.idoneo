<?php

namespace App\Console\Commands;

use App\Models\Mailbox;
use App\Services\Classification\EmailClassificationService;
use App\Services\Imap\MailboxConnectionService;
use Illuminate\Console\Command;

class Start extends Command
{
    protected $signature = 'start';

    protected $description = 'Idoneo Mailtag – local dev menu (sync, classify, queue worker).';

    private const SYNC_LIMIT = 200;

    private const CLASSIFY_LIMIT = 50;

    public function handle(
        MailboxConnectionService $syncService,
        EmailClassificationService $classificationService
    ): int {
        $this->info('Idoneo Mailtag – local dev menu');
        $this->newLine();

        $options = [
            1 => 'Sync mailboxes (in-process, no queue)',
            2 => 'Classify unclassified emails',
            3 => 'Run queue worker (queue:work)',
            4 => 'Exit',
        ];

        while (true) {
            $choice = $this->choice('What do you want to run?', $options, '1');

            $key = $this->resolveChoiceKey($choice, $options);
            if ($key === null) {
                $this->warn('Unknown option. Try 1, 2, 3 or 4.');
                $this->newLine();
                continue;
            }

            if ($key === 4) {
                $this->info('Bye.');
                return self::SUCCESS;
            }

            if ($key === 3) {
                $this->info('Starting queue worker. Press Ctrl+C to stop.');
                $this->newLine();
                return $this->call('queue:work');
            }

            if ($key === 1) {
                $this->runSync($syncService, $classificationService);
                continue;
            }

            if ($key === 2) {
                $this->runClassify($classificationService);
            }
        }
    }

    private function runSync(
        MailboxConnectionService $syncService,
        EmailClassificationService $classificationService
    ): void {
        $mailboxes = Mailbox::all();
        if ($mailboxes->isEmpty()) {
            $this->warn('No mailboxes configured.');
            $this->newLine();
            return;
        }

        $totalSynced = 0;
        $totalClassified = 0;
        $limit = config('mailbox.classify_immediate_limit', 20);

        foreach ($mailboxes as $mailbox) {
            try {
                $count = $syncService->syncMessages($mailbox, self::SYNC_LIMIT);
                $totalSynced += $count;
                $emails = $mailbox->emails()
                    ->whereDoesntHave('classifications')
                    ->orderByDesc('message_date')
                    ->limit($limit)
                    ->get();
                foreach ($emails as $email) {
                    try {
                        $classificationService->classify($email);
                        $totalClassified++;
                    } catch (\Throwable) {
                        //
                    }
                }
            } catch (\Throwable $e) {
                $this->error("Mailbox [{$mailbox->name}]: " . $e->getMessage());
            }
        }

        $this->info("Sync done. {$totalSynced} email(s) synced, {$totalClassified} classified.");
        $this->newLine();
    }

    private function runClassify(EmailClassificationService $service): void
    {
        $this->call('mailtag:classify', ['--limit' => (string) self::CLASSIFY_LIMIT]);
        $this->newLine();
    }

    /**
     * Resolve user choice to option key (1-4). Handles both key and value return from choice().
     */
    private function resolveChoiceKey(mixed $choice, array $options): ?int
    {
        $key = $choice;
        if (is_string($choice) && ! is_numeric($choice)) {
            $key = array_search($choice, $options, true);
        }
        $key = is_int($key) || (is_string($key) && is_numeric($key)) ? (int) $key : null;
        return isset($options[$key]) ? $key : null;
    }
}
