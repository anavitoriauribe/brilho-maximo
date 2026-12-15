<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    // Lista todos os serviços cadastrados na tela principal
    public function index()
    {
        $servicos = Servico::orderBy('nome')->get();
        return view('servicos.index', compact('servicos'));
    }

    // Abre a tela com o formulário de novo serviço
    public function create()
    {
        return view('servicos.create');
    }

    // Valida e salva o novo serviço no PostgreSQL
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'duracao_minutos' => 'required|integer|min:1',
        ]);

        Servico::create($dados);

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço cadastrado com sucesso!');
    }

    // Abre a tela de edição com os dados atuais do serviço
    public function edit(Servico $servico)
    {
        return view('servicos.edit', compact('servico'));
    }

    // Atualiza os dados do serviço no banco
    public function update(Request $request, Servico $servico)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'duracao_minutos' => 'required|integer|min:1',
        ]);

        $servico->update($dados);

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço atualizado com sucesso!');
    }

    // Exclui o serviço do banco
    public function destroy(Servico $servico)
    {
        $servico->delete();

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço removido com sucesso!');
    }
}