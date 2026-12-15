<?php

namespace App\Http\Controllers;

use App\Models\Veiculo;
use App\Models\Cliente;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    // Lista todos os veículos já carregando os dados do proprietário
    public function index()
    {
        $veiculos = Veiculo::with('cliente')->orderBy('modelo')->get();
        return view('veiculos.index', compact('veiculos'));
    }

    // Exibe o formulário de cadastro enviando a lista de clientes
    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('veiculos.create', compact('clientes'));
    }

    // Valida, padroniza a placa em maiúsculo e salva o veículo
    public function store(Request $request)
    {
        $dados = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'placa' => 'required|string|max:10',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'cor' => 'nullable|string|max:50',
            'ano' => 'nullable|integer|min:1950|max:2030',
        ]);

        $dados['placa'] = strtoupper($dados['placa']);
        Veiculo::create($dados);

        return redirect()->route('veiculos.index')->with('sucesso', 'Veículo cadastrado com sucesso!');
    }

    // Exibe o formulário de edição com o veículo e a lista de clientes
    public function edit(Veiculo $veiculo)
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('veiculos.edit', compact('veiculo', 'clientes'));
    }

    // Atualiza os dados do veículo no banco
    public function update(Request $request, Veiculo $veiculo)
    {
        $dados = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'placa' => 'required|string|max:10',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'cor' => 'nullable|string|max:50',
            'ano' => 'nullable|integer|min:1950|max:2030',
        ]);

        $dados['placa'] = strtoupper($dados['placa']);
        $veiculo->update($dados);

        return redirect()->route('veiculos.index')->with('sucesso', 'Veículo atualizado com sucesso!');
    }

    // Remove o veículo do banco
    public function destroy(Veiculo $veiculo)
    {
        $veiculo->delete();
        return redirect()->route('veiculos.index')->with('sucesso', 'Veículo excluído com sucesso!');
    }
}