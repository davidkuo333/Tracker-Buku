<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::resource('buku', BukuController::class);

Route::get('/', [BukuController::class, 'index']);

Route::patch('buku/{buku}/status',
    [BukuController::class, 'updateStatus']
)->name('buku.updateStatus');