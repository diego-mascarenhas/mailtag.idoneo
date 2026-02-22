<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class EmailClassification extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::creating(function (EmailClassification $classification): void {
            if (empty($classification->slug)) {
                $classification->slug = Str::slug($classification->name);
            }
        });
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function emails(): BelongsToMany
    {
        return $this->belongsToMany(Email::class, 'classification_email')
            ->withTimestamps();
    }
}
