<?php

namespace App\Filament\Resources\Mailboxes\Tables;

use App\Jobs\SyncMailboxEmails;
use App\Services\Classification\EmailClassificationService;
use App\Services\Imap\MailboxConnectionService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class MailboxesTable
{
    /**
     * Max emails to sync per mailbox when running synchronously (no queue).
     */
    private const SYNC_LIMIT = 200;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('host')
                    ->searchable(),
                TextColumn::make('port')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('encryption')
                    ->searchable(),
                TextColumn::make('username')
                    ->searchable(),
                TextColumn::make('protocol')
                    ->searchable(),
                TextColumn::make('folder')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('sync')
                    ->label('Sync now')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('gray')
                    ->action(function (Model $record, MailboxConnectionService $service, EmailClassificationService $classificationService): void {
                        $mailbox = $record;
                        if (config('mailbox.sync_via_queue')) {
                            SyncMailboxEmails::dispatch($mailbox);
                            Notification::make()
                                ->title('Sync queued')
                                ->body('Emails will be synced in the background.')
                                ->success()
                                ->send();
                            return;
                        }
                        try {
                            $count = $service->syncMessages($mailbox, self::SYNC_LIMIT);
                            $classified = static::classifyImmediate($mailbox, $classificationService);
                            $body = $count > 0 ? "{$count} email(s) synced." : 'No new messages.';
                            if ($classified > 0) {
                                $body .= " {$classified} classified.";
                            }
                            Notification::make()
                                ->title('Sync completed')
                                ->body($body)
                                ->success()
                                ->send();
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Sync failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * When sync runs in-process (e.g. local), classify unclassified emails
     * immediately instead of queuing. Returns number classified.
     */
    private static function classifyImmediate(Model $mailbox, EmailClassificationService $service): int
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
                // Skip failed classifications, continue with rest
            }
        }
        return $emails->count();
    }
}
