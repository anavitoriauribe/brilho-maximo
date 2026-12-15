<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\AgendamentoController;

// Redireciona a página inicial para o catálogo de serviços
Route::get('/', function () {
    return redirect()->route('servicos.index');
});

// Rotas CRUD de todos os módulos do sistema
Route::resource('servicos', ServicoController::class);
Route::resource('clientes', ClienteController::class);
Route::resource('veiculos', VeiculoController::class);
Route::resource('agendamentos', AgendamentoController::class);