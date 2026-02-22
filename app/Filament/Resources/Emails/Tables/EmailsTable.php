<?php

namespace App\Filament\Resources\Emails\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('from_address')
                    ->label('From')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('subject')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),
                TextColumn::make('message_date')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('mailbox.name')
                    ->label('Mailbox')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('classifications.name')
                    ->label('Classifications')
                    ->badge()
                    ->separator(','),
                IconColumn::make('seen')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('flagged')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('message_date', 'desc')
            ->filters([
                SelectFilter::make('mailbox')
                    ->relationship('mailbox', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('classification')
                    ->relationship('classifications', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),
                Filter::make('message_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('From date'),
                        DatePicker::make('until')
                            ->label('Until date'),
                    ])
                    ->query(function (Builder $query, array $data): void {
                        $query
                            ->when($data['from'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('message_date', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('message_date', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = 'From ' . \Carbon\Carbon::parse($data['from'])->toFormattedDateString();
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = 'Until ' . \Carbon\Carbon::parse($data['until'])->toFormattedDateString();
                        }
                        return $indicators;
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
