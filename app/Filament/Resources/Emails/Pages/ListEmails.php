<?php

namespace App\Filament\Resources\Emails\Pages;

use App\Filament\Resources\Emails\EmailResource;
use App\Jobs\SyncMailboxEmails;
use App\Services\Classification\EmailClassificationService;
use App\Services\Imap\MailboxConnectionService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Throwable;

class ListEmails extends ListRecords
{
    protected static string $resource = EmailResource::class;

    private const SYNC_LIMIT_PER_MAILBOX = 200;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncAll')
                ->label('Sync all mailboxes')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->action(function (MailboxConnectionService $service, EmailClassificationService $classificationService): void {
                    $tenant = Filament::getTenant();
                    if (! $tenant) {
                        Notification::make()
                            ->title('No team selected')
                            ->danger()
                            ->send();
                        return;
                    }
                    if (config('mailbox.sync_via_queue')) {
                        $count = 0;
                        foreach ($tenant->mailboxes as $mailbox) {
                            SyncMailboxEmails::dispatch($mailbox);
                            $count++;
                        }
                        Notification::make()
                            ->title($count > 0 ? "Sync queued for {$count} mailbox(es)." : 'No mailboxes to sync.')
                            ->success()
                            ->send();
                        return;
                    }
                    $totalEmails = 0;
                    $totalClassified = 0;
                    $errors = [];
                    foreach ($tenant->mailboxes as $mailbox) {
                        try {
                            $totalEmails += $service->syncMessages($mailbox, self::SYNC_LIMIT_PER_MAILBOX);
                            $totalClassified += $this->classifyImmediate($mailbox, $classificationService);
                        } catch (Throwable $e) {
                            $errors[] = $mailbox->name . ': ' . $e->getMessage();
                        }
                    }
                    $body = $totalEmails > 0 ? "{$totalEmails} email(s) synced." : 'No new messages.';
                    if ($totalClassified > 0) {
                        $body .= " {$totalClassified} classified.";
                    }
                    if (count($errors) > 0) {
                        Notification::make()
                            ->title('Sync completed with errors')
                            ->body($body . ' ' . implode(' ', $errors))
                            ->warning()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Sync completed')
                            ->body($body)
                            ->success()
                            ->send();
                    }
                }),
        ];
    }

    private function classifyImmediate($mailbox, EmailClassificationService $service): int
    {
        $limit = config('mailbox.classify_immediate_limit', 20);
        $emails = $mailbox->emails()
            ->whereDoesntHave('classifications')
            ->orderByDesc('message_date')
            ->limit($limit)
            ->get();
        foreach ($emails as $email) {
            try {
                $service->classify($email);
            } catch (Throwable) {
                //
            }
        }
        return $emails->count();
    }
}
