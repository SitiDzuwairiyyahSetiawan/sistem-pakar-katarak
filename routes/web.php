<?php

use App\Http\Controllers\ExpertSystemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExpertSystemController::class, 'index'])->name('home');
Route::get('/diagnosis', [ExpertSystemController::class, 'create'])->name('diagnosis.create');
Route::post('/diagnosis', [ExpertSystemController::class, 'store'])->name('diagnosis.store');
Route::get('/diagnosis/result/{id}', [ExpertSystemController::class, 'result'])->name('diagnosis.result');
Route::get('/diagnosis/history', [ExpertSystemController::class, 'history'])->name('diagnosis.history');