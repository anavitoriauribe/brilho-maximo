<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Veiculo;
use App\Models\Servico;
use Illuminate\Http\Request;

class AgendamentoController extends Controller
{
    // Lista os agendamentos em ordem cronológica com cliente, veículo e serviço
    public function index()
    {
        $agendamentos = Agendamento::with(['cliente', 'veiculo', 'servico'])
            ->orderBy('data_hora', 'asc')
            ->get();

        return view('agendamentos.index', compact('agendamentos'));
    }

    // Carrega clientes, veículos e serviços para preencher os selects do formulário
    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        $veiculos = Veiculo::with('cliente')->orderBy('modelo')->get();
        $servicos = Servico::orderBy('nome')->get();

        return view('agendamentos.create', compact('clientes', 'veiculos', 'servicos'));
    }

    // Valida e registra o novo agendamento
    public function store(Request $request)
    {
        $dados = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'veiculo_id' => 'required|exists:veiculos,id',
            'servico_id' => 'required|exists:servicos,id',
            'data_hora' => 'required|date',
            'status' => 'required|in:pendente,em_andamento,concluido,cancelado',
            'observacoes' => 'nullable|string',
        ]);

        Agendamento::create($dados);

        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento realizado com sucesso!');
    }

    // Exibe o formulário de edição do agendamento
    public function edit(Agendamento $agendamento)
    {
        $clientes = Cliente::orderBy('nome')->get();
        $veiculos = Veiculo::with('cliente')->orderBy('modelo')->get();
        $servicos = Servico::orderBy('nome')->get();

        return view('agendamentos.edit', compact('agendamento', 'clientes', 'veiculos', 'servicos'));
    }

    // Atualiza horário, serviço ou status do agendamento
    public function update(Request $request, Agendamento $agendamento)
    {
        $dados = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'veiculo_id' => 'required|exists:veiculos,id',
            'servico_id' => 'required|exists:servicos,id',
            'data_hora' => 'required|date',
            'status' => 'required|in:pendente,em_andamento,concluido,cancelado',
            'observacoes' => 'nullable|string',
        ]);

        $agendamento->update($dados);

        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento atualizado com sucesso!');
    }

    // Exclui o agendamento do banco
    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();
        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento excluído com sucesso!');
    }
}