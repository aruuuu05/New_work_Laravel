<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::table('users', function (Blueprint $collection) {
            $collection->index(
                'email',
                name: 'users_email_unique',
                options: [
                    'unique' => true,
                ]
            );
        });

        Schema::table('companies', function (Blueprint $collection) {
            $collection->index(
                'owner_id',
                name: 'companies_owner_id_index'
            );

            $collection->index(
                'created_at',
                name: 'companies_created_at_index'
            );
        });

        Schema::table('teams', function (Blueprint $collection) {
            $collection->index(
                'company_id',
                name: 'teams_company_id_index'
            );

            $collection->index(
                [
                    'company_id' => 1,
                    'created_at' => -1,
                ],
                name: 'teams_company_created_index'
            );
        });

        Schema::table('channels', function (Blueprint $collection) {
            $collection->index(
                'company_id',
                name: 'channels_company_id_index'
            );

            $collection->index(
                'team_id',
                name: 'channels_team_id_index'
            );

            $collection->index(
                'type',
                name: 'channels_type_index'
            );

            $collection->index(
                'direct_key',
                name: 'channels_direct_key_unique',
                options: [
                    'unique' => true,
                    'sparse' => true,
                ]
            );

            $collection->index(
                [
                    'company_id' => 1,
                    'type' => 1,
                    'created_at' => -1,
                ],
                name: 'channels_company_type_created_index'
            );

            $collection->index(
                [
                    'team_id' => 1,
                    'type' => 1,
                    'created_at' => -1,
                ],
                name: 'channels_team_type_created_index'
            );
        });

        Schema::table('messages', function (Blueprint $collection) {
            $collection->index(
                'channel_id',
                name: 'messages_channel_id_index'
            );

            $collection->index(
                'sender_id',
                name: 'messages_sender_id_index'
            );

            $collection->index(
                [
                    'channel_id' => 1,
                    'created_at' => -1,
                ],
                name: 'messages_channel_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $collection) {
            $collection->dropIndex('users_email_unique');
        });

        Schema::table('companies', function (Blueprint $collection) {
            $collection->dropIndex('companies_owner_id_index');
            $collection->dropIndex('companies_created_at_index');
        });

        Schema::table('teams', function (Blueprint $collection) {
            $collection->dropIndex('teams_company_id_index');
            $collection->dropIndex('teams_company_created_index');
        });

        Schema::table('channels', function (Blueprint $collection) {
            $collection->dropIndex('channels_company_id_index');
            $collection->dropIndex('channels_team_id_index');
            $collection->dropIndex('channels_type_index');
            $collection->dropIndex('channels_direct_key_unique');
            $collection->dropIndex('channels_company_type_created_index');
            $collection->dropIndex('channels_team_type_created_index');
        });

        Schema::table('messages', function (Blueprint $collection) {
            $collection->dropIndex('messages_channel_id_index');
            $collection->dropIndex('messages_sender_id_index');
            $collection->dropIndex('messages_channel_created_index');
        });
    }
};