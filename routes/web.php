<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicoController;

// Redireciona a página inicial (/) direto para a tela de Serviços
Route::get('/', function () {
    return redirect()->route('servicos.index');
});

// Cria todas as rotas web (index, create, store, edit, update, destroy) para Serviços
Route::resource('servicos', ServicoController::class);