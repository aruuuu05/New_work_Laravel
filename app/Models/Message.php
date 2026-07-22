<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class Message extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'channel_id',
        'sender_id',
        'body',
        'attachment',
    ];

    protected function casts(): array
    {
        return [
            'attachment' => 'array',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(
            Channel::class,
            'channel_id'
        );
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'sender_id'
        );
    }
}