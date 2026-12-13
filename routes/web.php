<?php

use App\Http\Controllers\LapanganController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/lapangan');
Route::resource('lapangan', LapanganController::class)->except(['show']);

Route::get('/api/lapangans', function () {
    return \App\Models\Lapangan::all();
});