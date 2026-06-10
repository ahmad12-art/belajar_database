<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaRawController;
use App\Http\Controllers\MahasiswaQBController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| RAW SQL
|--------------------------------------------------------------------------
*/

Route::get('/raw', [MahasiswaRawController::class,'index'])->name('raw.index');
Route::get('/raw/create', [MahasiswaRawController::class,'create'])->name('raw.create');
Route::post('/raw', [MahasiswaRawController::class,'store'])->name('raw.store');
Route::get('/raw/{id}/edit', [MahasiswaRawController::class,'edit'])->name('raw.edit');
Route::put('/raw/{id}', [MahasiswaRawController::class,'update'])->name('raw.update');
Route::delete('/raw/{id}', [MahasiswaRawController::class,'destroy'])->name('raw.destroy');

/*
|--------------------------------------------------------------------------
| QUERY BUILDER
|--------------------------------------------------------------------------
*/

Route::get('/qb', [MahasiswaQBController::class,'index'])->name('qb.index');
Route::get('/qb/create', [MahasiswaQBController::class,'create'])->name('qb.create');
Route::post('/qb', [MahasiswaQBController::class,'store'])->name('qb.store');
Route::get('/qb/{id}/edit', [MahasiswaQBController::class,'edit'])->name('qb.edit');
Route::put('/qb/{id}', [MahasiswaQBController::class,'update'])->name('qb.update');
Route::delete('/qb/{id}', [MahasiswaQBController::class,'destroy'])->name('qb.destroy');