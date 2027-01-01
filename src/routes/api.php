<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InmueblesController;
use App\Http\Controllers\Api\LeadsController;

Route::get('/inmuebles', [InmueblesController::class, 'index'])->name('api.inmuebles.index');
Route::get('/inmuebles/{id}', [InmueblesController::class, 'show'])->name('api.inmuebles.show');
// Lead desde el asistente (InterIACore): crea, asigna agente y avisa.
Route::post('/leads', [LeadsController::class, 'store'])->middleware('throttle:10,1')->name('api.leads.store');
