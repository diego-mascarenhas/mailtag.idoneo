<?php

namespace App\Console\Commands;

use App\Models\Email;
use App\Models\Mailbox;
use App\Models\Team;
use App\Services\Classification\EmailClassificationService;
use Illuminate\Console\Command;

class ClassifyEmailsCommand extends Command
{
    protected $signature = 'mailtag:classify
                            {--mailbox= : Classify only emails from this mailbox ID}
                            {--team= : Classify only emails from this team ID}
                            {--limit=50 : Max number of unclassified emails to process}';

    protected $description = 'Classify unclassified emails (runs in-process, no queue).';

    public function handle(EmailClassificationService $service): int
    {
        $mailboxId = $this->option('mailbox');
        $teamId = $this->option('team');
        $limit = (int) $this->option('limit');

        $query = Email::query()
            ->whereDoesntHave('classifications')
            ->orderByDesc('message_date');

        if ($mailboxId !== null) {
            $mailbox = Mailbox::find($mailboxId);
            if ($mailbox === null) {
                $this->error("Mailbox [{$mailboxId}] not found.");
                return self::FAILURE;
            }
            $query->where('mailbox_id', $mailbox->id);
        }

        if ($teamId !== null) {
            $team = Team::find($teamId);
            if ($team === null) {
                $this->error("Team [{$teamId}] not found.");
                return self::FAILURE;
            }
            $query->where('team_id', $team->id);
        }

        $emails = $query->limit($limit)->get();

        if ($emails->isEmpty()) {
            $this->info('No unclassified emails to process.');
            return self::SUCCESS;
        }

        $this->info("Classifying {$emails->count()} email(s)...");
        $bar = $this->output->createProgressBar($emails->count());
        $bar->start();

        $ok = 0;
        foreach ($emails as $email) {
            if (! $email instanceof Email) {
                continue;
            }
            try {
                $service->classify($email);
                $ok++;
            } catch (\Throwable $e) {
                $this->newLine();
                $this->warn("Skip email ID {$email->id}: " . $e->getMessage());
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Done. {$ok} email(s) classified.");

        return self::SUCCESS;
    }
}
