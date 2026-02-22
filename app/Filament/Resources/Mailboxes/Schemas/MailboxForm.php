<?php

namespace App\Filament\Resources\Mailboxes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MailboxForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('host')
                    ->required()
                    ->maxLength(255),
                TextInput::make('port')
                    ->required()
                    ->numeric()
                    ->default(993),
                Select::make('encryption')
                    ->options([
                        'ssl' => 'SSL',
                        'tls' => 'TLS',
                        'none' => 'None',
                    ])
                    ->default('ssl')
                    ->required(),
                TextInput::make('username')
                    ->required()
                    ->maxLength(255),
                TextInput::make('password')
                    ->password()
                    ->required()
                    ->dehydrated(true)
                    ->revealable(),
                Select::make('protocol')
                    ->options([
                        'imap' => 'IMAP',
                        'pop3' => 'POP3',
                    ])
                    ->default('imap')
                    ->required(),
                TextInput::make('folder')
                    ->default('INBOX')
                    ->maxLength(255),
            ]);
    }
}
