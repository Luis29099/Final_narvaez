<?php

use App\Http\Controllers\AgendaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
 Route::get('agendas', [AgendaController::class,'index'])->name('api.v1.agendas.index');
 Route::post('agendas', [AgendaController::class,'store'])->name('api.v1.agendas.store');
 Route::get('agendas/{agenda}', [AgendaController::class,'show'])->name('api.v1.agendas.show');