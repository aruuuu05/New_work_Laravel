<?php
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
Route::post('/teams/create',[TeamController::class,'create'])->name('teams.create');
Route::post('/teams/read',[TeamController::class,'read'])->name('teams.read');
Route::post('/teams/update',[TeamController::class,'update'])->name('teams.update');
Route::post('/teams/delete',[TeamController::class,'delete'])->name('teams.delete');
