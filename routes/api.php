<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\AgendamentoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Cria automaticamente todas as rotas de CRUD (GET, POST, PUT, DELETE) para cada recurso
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('veiculos', VeiculoController::class);
Route::apiResource('servicos', ServicoController::class);
Route::apiResource('agendamentos', AgendamentoController::class);