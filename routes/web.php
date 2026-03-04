<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\CeritaController;  

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

     Route::get('laporan/create', function () {
        return view('create laporan');
    })->name('create');
     Route::get('cerita/create', function () {
        return view('create');
    })->name('create cerita');




});


    Route::get('/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/store', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/index', [LaporanController::class, 'index'])->name('laporan.index');

   
    Route::get('/cerita/index/', [CeritaController::class, 'index'])->name('cerita.index');
    Route::get('/cerita/create', [CeritaController::class, 'create'])->name('cerita.create');
    Route::post('/cerita/store', [CeritaController::class, 'store'])->name('cerita.store');
    Route::get('/cerita/{id}', [CeritaController::class, 'show'])->name('cerita.show');
    Route::get('/cerita/{id}/edit', [CeritaController::class, 'edit'])->name('cerita.edit');
    Route::put('/cerita/{id}', [CeritaController::class, 'update'])->name('cerita.update');
    Route::delete('/cerita/{id}', [CeritaController::class, 'destroy'])->name('cerita.destroy');

