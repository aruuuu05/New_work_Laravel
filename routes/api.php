<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware('require.json')
    ->group(function (): void {
        require __DIR__ . '/auth.php';

        Route::middleware('auth.token')
            ->group(function (): void {
                require __DIR__ . '/companies.php';
                require __DIR__ . '/teams.php';
                require __DIR__ . '/members.php';
                require __DIR__ . '/channels.php';
                require __DIR__ . '/messages.php';
            });
    });