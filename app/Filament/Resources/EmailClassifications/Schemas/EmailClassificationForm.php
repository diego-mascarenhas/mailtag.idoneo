<?php

namespace App\Filament\Resources\EmailClassifications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmailClassificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->required(),
            ]);
    }
}
