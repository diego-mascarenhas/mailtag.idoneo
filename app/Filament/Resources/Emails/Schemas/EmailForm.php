<?php

namespace App\Filament\Resources\Emails\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('from_address')
                    ->label('From')
                    ->disabled(),
                TextInput::make('to_address')
                    ->label('To')
                    ->disabled(),
                TextInput::make('subject')
                    ->disabled(),
                DateTimePicker::make('message_date')
                    ->label('Date')
                    ->disabled(),
                Textarea::make('body_text')
                    ->label('Body')
                    ->columnSpanFull()
                    ->disabled()
                    ->rows(15),
                Toggle::make('seen')
                    ->disabled(),
                Toggle::make('flagged')
                    ->disabled(),
            ]);
    }
}
