@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <!-- Cabeçalho e botão de novo agendamento -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-gold text-uppercase fw-bold small">Controle Operacional</span>
            <h2 class="fw-bold mb-0">Agenda de Atendimentos</h2>
        </div>
        <a href="{{ route('agendamentos.create') }}" class="btn btn-gold">
            <i class="bi bi-calendar-plus-fill me-1"></i> Novo Agendamento
        </a>
    </div>

    <!-- Tabela de agendamentos com badges de status -->
    <div class="card bg-card-dark shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-gold text-uppercase small">
                            <th class="ps-4">Data / Hora</th>
                            <th>Cliente</th>
                            <th>Veículo</th>
                            <th>Serviço</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agendamentos as $agendamento)
                            <tr>
                                <td class="ps-4 fw-bold">
                                    {{ \Carbon\Carbon::parse($agendamento->data_hora)->format('d/m/Y H:i') }}
                                </td>
                                <td>{{ $agendamento->cliente->nome }}</td>
                                <td>
                                    <span class="badge bg-secondary me-1">{{ $agendamento->veiculo->placa }}</span>
                                    {{ $agendamento->veiculo->modelo }}
                                </td>
                                <td>
                                    {{ $agendamento->servico->nome }}
                                    <div class="small text-gold">R$ {{ number_format($agendamento->servico->preco, 2, ',', '.') }}</div>
                                </td>
                                <td>
                                    @if($agendamento->status === 'pendente')
                                        <span class="badge bg-warning text-dark">Pendente</span>
                                    @elseif($agendamento->status === 'em_andamento')
                                        <span class="badge bg-info text-dark">Em Andamento</span>
                                    @elseif($agendamento->status === 'concluido')
                                        <span class="badge bg-success">Concluído</span>
                                    @else
                                        <span class="badge bg-danger">Cancelado</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('agendamentos.edit', $agendamento->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('agendamentos.destroy', $agendamento->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este agendamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Nenhum agendamento registrado ainda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection