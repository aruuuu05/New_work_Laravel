<?php
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;
Route::post('/members/create',[MemberController::class,'create'])->name('members.create');
Route::post('/members/read',[MemberController::class,'read'])->name('members.read');
Route::post('/members/update',[MemberController::class,'update'])->name('members.update');
Route::post('/members/delete',[MemberController::class,'delete'])->name('members.delete');
