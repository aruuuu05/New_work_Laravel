<?php
use App\Http\Controllers\ChannelController;
use Illuminate\Support\Facades\Route;
Route::post('/channels/create',[ChannelController::class,'create'])->name('channels.create');
Route::post('/channels/read',[ChannelController::class,'read'])->name('channels.read');
Route::post('/channels/update',[ChannelController::class,'update'])->name('channels.update');
Route::post('/channels/delete',[ChannelController::class,'delete'])->name('channels.delete');
