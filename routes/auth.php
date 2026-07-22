<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
Route::post('/auth/register',[AuthController::class,'register'])->name('auth.register');
Route::post('/auth/login',[AuthController::class,'login'])->name('auth.login');
Route::middleware('auth.token')->group(function (): void {
    Route::post('/auth/profile',[AuthController::class,'profile'])->name('auth.profile');
    Route::post('/auth/logout',[AuthController::class,'logout'])->name('auth.logout');
});
