<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Servico;
use App\Models\Veiculo;
use Illuminate\Http\Request;

class AgendamentoController extends Controller
{
    /**
     * Lista todos os agendamentos ordenados por data e horário,
     * carregando os relacionamentos (Eager Loading) para otimizar consultas.
     */
    public function index()
    {
        $agendamentos = Agendamento::with(['cliente', 'veiculo', 'servico'])
            ->orderBy('data_hora', 'asc')
            ->get();

        return view('agendamentos.index', compact('agendamentos'));
    }

    /**
     * Exibe o formulário de cadastro de um novo agendamento.
     */
    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        $veiculos = Veiculo::with('cliente')->orderBy('modelo')->get();
        $servicos = Servico::orderBy('nome')->get();

        return view('agendamentos.create', compact('clientes', 'veiculos', 'servicos'));
    }

    /**
     * Valida as regras de negócio e salva um novo agendamento no banco de dados.
     */
    public function store(Request $request)
    {
        $dados = $this->validarAgendamento($request);

        Agendamento::create($dados);

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento cadastrado com sucesso!');
    }

    /**
     * Redireciona a rota show diretamente para o formulário de edição.
     */
    public function show(Agendamento $agendamento)
    {
        return redirect()->route('agendamentos.edit', $agendamento);
    }

    /**
     * Exibe o formulário de edição de um agendamento existente.
     */
    public function edit(Agendamento $agendamento)
    {
        $clientes = Cliente::orderBy('nome')->get();
        $veiculos = Veiculo::with('cliente')->orderBy('modelo')->get();
        $servicos = Servico::orderBy('nome')->get();

        return view('agendamentos.edit', compact('agendamento', 'clientes', 'veiculos', 'servicos'));
    }

    /**
     * Valida as regras de negócio e atualiza um agendamento existente.
     */
    public function update(Request $request, Agendamento $agendamento)
    {
        $dados = $this->validarAgendamento($request, $agendamento->id);

        $agendamento->update($dados);

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }

    /**
     * Exclui um agendamento do banco de dados.
     */
    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento excluído com sucesso!');
    }

    /**
     * Centraliza a validação HTTP e aciona as regras de domínio dos Models (DRY).
     *
     * @param  Request   $request
     * @param  int|null  $ignorarId  ID do próprio agendamento na edição para não bloquear a si mesmo.
     * @return array
     */
    private function validarAgendamento(Request $request, ?int $ignorarId = null): array
    {
        // 1. Validação dos campos obrigatórios e bloqueio de datas/horários que já passaram
        $dados = $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'veiculo_id'  => 'required|exists:veiculos,id',
            'servico_id'  => 'required|exists:servicos,id',
            'data_hora'   => 'required|date|after:now',
            'status'      => 'required|string|max:50',
            'observacoes' => 'nullable|string|max:500',
        ], [
            'cliente_id.required' => 'Selecione um cliente.',
            'veiculo_id.required' => 'Selecione um veículo.',
            'servico_id.required' => 'Selecione um serviço.',
            'data_hora.required'  => 'Informe a data e o horário do agendamento.',
            'data_hora.after'     => 'Não é possível agendar para uma data ou horário que já passou.',
        ]);

        // 2. Regra de domínio (Model Veiculo): impede vincular carro de um cliente a outro
        if (! Veiculo::pertenceAoCliente($dados['veiculo_id'], $dados['cliente_id'])) {
            back()->withInput()
                ->withErrors(['veiculo_id' => 'O veículo selecionado não pertence ao cliente informado.'])
                ->throwResponse();
        }

        // 3. Regra de domínio (Model Agendamento): impede conflito de agenda no mesmo dia e horário
        if (! Agendamento::horarioDisponivel($dados['data_hora'], $ignorarId)) {
            back()->withInput()
                ->withErrors(['data_hora' => 'Já existe um agendamento ativo para este mesmo dia e horário.'])
                ->throwResponse();
        }

        return $dados;
    }
}