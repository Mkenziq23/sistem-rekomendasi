<?php

use App\Http\Controllers\KandidatController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\RekomendasiController;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('perusahaan.create'));

Route::resource('kandidat', KandidatController::class);
Route::resource('perusahaan', RekomendasiController::class);

Route::get('rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');

Route::get('/import', fn () => view('import'))->name('import.page');
Route::post('/kandidat/import', [KandidatController::class, 'import'])->name('kandidat.import');
Route::post('/perusahaan/import', [RekomendasiController::class, 'import'])->name('perusahaan.import');
