<?php
use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;
Route::post('/companies/create',[CompanyController::class,'create'])->name('companies.create');
Route::post('/companies/read',[CompanyController::class,'read'])->name('companies.read');
Route::post('/companies/update',[CompanyController::class,'update'])->name('companies.update');
Route::post('/companies/delete',[CompanyController::class,'delete'])->name('companies.delete');
