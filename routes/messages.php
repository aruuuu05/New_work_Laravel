<?php
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
Route::post('/messages/create',[MessageController::class,'create'])->name('messages.create');
Route::post('/messages/read',[MessageController::class,'read'])->name('messages.read');
Route::post('/messages/update',[MessageController::class,'update'])->name('messages.update');
Route::post('/messages/delete',[MessageController::class,'delete'])->name('messages.delete');
