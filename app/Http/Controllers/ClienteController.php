<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Lista todos os clientes em ordem alfabética com a contagem de veículos
    public function index()
    {
        $clientes = Cliente::withCount('veiculos')->orderBy('nome')->get();
        return view('clientes.index', compact('clientes'));
    }

    // Exibe o formulário de cadastro de cliente
    public function create()
    {
        return view('clientes.create');
    }

    // Valida e salva um novo cliente no banco
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Cliente::create($dados);

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente cadastrado com sucesso!');
    }

    // Exibe o formulário de edição com os dados do cliente
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    // Atualiza os dados do cliente no banco
    public function update(Request $request, Cliente $cliente)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $cliente->update($dados);

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    // Remove o cliente do banco
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente excluído com sucesso!');
    }
}