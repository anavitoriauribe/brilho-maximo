<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Servico;
use App\Models\Veiculo;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AgendamentoController extends Controller
{
    // Lista todos os agendamentos com seus relacionamentos (Eager Loading)
    public function index()
    {
        $agendamentos = Agendamento::with(['cliente', 'veiculo', 'servico'])->orderBy('data_hora')->get();

        return view('agendamentos.index', compact('agendamentos'));
    }

    // Exibe o formulário de criação
    public function create()
    {
        return view('agendamentos.create', $this->dadosFormulario());
    }

    // Valida regras e salva novo agendamento
    public function store(Request $request)
    {
        Agendamento::create($this->validar($request));

        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento cadastrado com sucesso!');
    }

    // Redireciona show para a edição
    public function show(Agendamento $agendamento)
    {
        return redirect()->route('agendamentos.edit', $agendamento);
    }

    // Exibe o formulário de edição
    public function edit(Agendamento $agendamento)
    {
        return view('agendamentos.edit', array_merge(compact('agendamento'), $this->dadosFormulario()));
    }

    // Valida regras e atualiza o agendamento
    public function update(Request $request, Agendamento $agendamento)
    {
        $agendamento->update($this->validar($request, $agendamento->id));

        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento atualizado com sucesso!');
    }

    // Exclui o agendamento
    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')->with('sucesso', 'Agendamento excluído com sucesso!');
    }

    // Evita repetir as mesmas consultas no create() e no edit()
    private function dadosFormulario(): array
    {
        return [
            'clientes' => Cliente::orderBy('nome')->get(),
            'veiculos' => Veiculo::with('cliente')->orderBy('modelo')->get(),
            'servicos' => Servico::orderBy('nome')->get(),
        ];
    }

    // Centraliza a validação HTTP e aciona as regras de domínio dos Models
    private function validar(Request $request, ?int $ignorarId = null): array
    {
        $dados = $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'veiculo_id'  => 'required|exists:veiculos,id',
            'servico_id'  => 'required|exists:servicos,id',
            'data_hora'   => 'required|date|after:now',
            'status'      => 'required|string|max:50',
            'observacoes' => 'nullable|string|max:500',
        ], [
            'data_hora.after' => 'Não é possível agendar para uma data ou horário que já passou.',
        ]);

        if (! Veiculo::pertenceAoCliente($dados['veiculo_id'], $dados['cliente_id'])) {
            throw ValidationException::withMessages(['veiculo_id' => 'O veículo selecionado não pertence ao cliente informado.']);
        }

        if (! Agendamento::horarioDisponivel($dados['data_hora'], $ignorarId)) {
            throw ValidationException::withMessages(['data_hora' => 'Já existe um agendamento ativo para este mesmo dia e horário.']);
        }

        return $dados;
    }
}