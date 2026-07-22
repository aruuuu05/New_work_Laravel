<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('auth_tokens', function (Blueprint $collection) {
            $collection->index(
                'token_hash',
                options: [
                    'unique' => true,
                ]
            );

            $collection->index('user_id');

            $collection->index('expires_at');

            $collection->index('revoked_at');

            $collection->index([
                'token_hash' => 1,
                'revoked_at' => 1,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_tokens');
    }
};