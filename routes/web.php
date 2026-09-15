<?php

use App\Http\Controllers\SimulatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SimulatorController::class, 'index'])->name('simulator.index');
Route::post('/profiles', [SimulatorController::class, 'create'])->name('simulator.create');
Route::get('/profiles/{id}', [SimulatorController::class, 'edit'])->name('simulator.edit');
Route::post('/profiles/{id}', [SimulatorController::class, 'updateBits'])->name('simulator.update');
Route::post('/profiles/{id}/toggle', [SimulatorController::class, 'toggleActive'])->name('simulator.toggle');
Route::delete('/profiles/{id}', [SimulatorController::class, 'destroy'])->name('simulator.destroy');
Route::get('/logs', [SimulatorController::class, 'logs'])->name('simulator.logs');
Route::post('/test', [SimulatorController::class, 'test'])->name('simulator.test');