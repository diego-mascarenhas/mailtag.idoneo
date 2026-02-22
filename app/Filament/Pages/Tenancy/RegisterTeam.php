<?php

namespace App\Filament\Pages\Tenancy;

use App\Actions\Jetstream\CreateTeam;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\RegisterTenant as BaseRegisterTenant;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class RegisterTeam extends BaseRegisterTenant
{
    public static function getLabel(): string
    {
        return 'Create team';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Team name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRegistration(array $data): Model
    {
        $user = auth()->user();

        return app(CreateTeam::class)->create($user, [
            'name' => $data['name'],
        ]);
    }
}
