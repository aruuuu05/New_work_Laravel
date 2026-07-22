<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;
use MongoDB\Laravel\Relations\BelongsToMany;
use MongoDB\Laravel\Relations\HasMany;

class Company extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'owner_id',
        'name',
        'email',
        'phone',
        'address',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class
        );
    }

    public function teams(): HasMany
    {
        return $this->hasMany(
            Team::class,
            'company_id'
        );
    }

    public function directChannels(): HasMany
    {
        return $this->hasMany(
            Channel::class,
            'company_id'
        )->where('type', 'direct');
    }
}