<?php

use App\Http\Controllers\AhpController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

// 1. Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// 2. Pemilihan Pengaturan (Default vs Pengaturan Sendiri)
Route::get('/pengaturan', [SetupController::class, 'index'])
    ->name('setup.index');

Route::post('/pengaturan/default', [SetupController::class, 'useDefault'])
    ->name('setup.default');

Route::post('/pengaturan/custom', [SetupController::class, 'useCustom'])
    ->name('setup.custom');

// 3. Pengelolaan Kriteria
Route::get('/criteria', [CriteriaController::class, 'index'])
    ->name('criteria.index');

Route::post('/criteria', [CriteriaController::class, 'store'])
    ->name('criteria.store');

Route::post('/criteria/custom', [CriteriaController::class, 'storeCustom'])
    ->name('criteria.custom.store');

Route::put('/criteria/{criterion}', [CriteriaController::class, 'update'])
    ->name('criteria.update');

Route::delete('/criteria/{criterion}', [CriteriaController::class, 'destroy'])
    ->name('criteria.destroy');

// 4 & 5. Pembobotan Kriteria & Uji Konsistensi AHP
Route::get('/ahp', [AhpController::class, 'index'])
    ->name('ahp.index');

Route::post('/ahp/calculate', [AhpController::class, 'calculate'])
    ->name('ahp.calculate');

// 6 & 7. Pengelolaan Alternatif & Input Nilai Alternatif (Matriks Keputusan)
Route::get('/alternatives', [AlternativeController::class, 'index'])
    ->name('alternatives.index');

Route::post('/alternatives/mode/{mode}', [AlternativeController::class, 'selectMode'])
    ->name('alternatives.mode');

Route::get('/alternatives/create', [AlternativeController::class, 'create'])
    ->name('alternatives.create');

Route::post('/alternatives', [AlternativeController::class, 'store'])
    ->name('alternatives.store');

Route::put('/alternatives/{alternative}', [AlternativeController::class, 'update'])
    ->name('alternatives.update');

Route::patch('/alternatives/{alternative}/toggle', [AlternativeController::class, 'toggleSelection'])
    ->name('alternatives.toggle');

Route::delete('/alternatives/{alternative}', [AlternativeController::class, 'destroy'])
    ->name('alternatives.destroy');

Route::post('/alternatives/import', [AlternativeController::class, 'importCsv'])
    ->name('alternatives.import');

Route::get('/alternatives/values', [AlternativeController::class, 'values'])
    ->name('alternatives.values');

Route::post('/alternatives/values', [AlternativeController::class, 'storeValues'])
    ->name('alternatives.values.store');

// 8 & 9. Perhitungan TOPSIS & Hasil Perangkingan
Route::get('/perhitungan', [TopsisController::class, 'index'])
    ->name('topsis.index');

Route::get('/hasil-perangkingan', [TopsisController::class, 'ranking'])
    ->name('ranking.index');

Route::get('/hasil-perangkingan/export', [TopsisController::class, 'exportCsv'])
    ->name('ranking.export');
