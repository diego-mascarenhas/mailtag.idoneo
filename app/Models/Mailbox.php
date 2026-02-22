<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mailbox extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'protocol',
        'folder',
    ];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'password' => 'encrypted',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function emails(): HasMany
    {
        return $this->hasMany(Email::class);
    }
}
