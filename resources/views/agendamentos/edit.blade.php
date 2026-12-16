@extends('layouts.app')

@section('conteudo')
<div class="container py-4" style="max-width: 720px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-gold text-uppercase fw-bold small">Agenda de Atendimentos</span>
            <h2 class="fw-bold mb-0">Editar Agendamento #{{ $agendamento->id }}</h2>
        </div>
        <a href="{{ route('agendamentos.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Voltar
        </a>
    </div>

    {{-- Exibe alertas de erro caso alguma regra de validação bloqueie a atualização --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow mb-4" role="alert">
            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Não foi possível atualizar o agendamento:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-card-dark shadow">
        <div class="card-body p-4">
            <form action="{{ route('agendamentos.update', $agendamento->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="cliente_id" class="form-label fw-semibold">Cliente</label>
                    <select name="cliente_id" id="cliente_id" class="form-select bg-dark text-light border-secondary" required>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ old('cliente_id', $agendamento->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="veiculo_id" class="form-label fw-semibold">Veículo</label>
                    <select name="veiculo_id" id="veiculo_id" class="form-select bg-dark text-light border-secondary" required>
                        @foreach ($veiculos as $veiculo)
                            <option value="{{ $veiculo->id }}" {{ old('veiculo_id', $agendamento->veiculo_id) == $veiculo->id ? 'selected' : '' }}>
                                {{ $veiculo->modelo }} ({{ $veiculo->placa }}) — Proprietário: {{ $veiculo->cliente->nome ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="servico_id" class="form-label fw-semibold">Serviço</label>
                    <select name="servico_id" id="servico_id" class="form-select bg-dark text-light border-secondary" required>
                        @foreach ($servicos as $servico)
                            <option value="{{ $servico->id }}" {{ old('servico_id', $agendamento->servico_id) == $servico->id ? 'selected' : '' }}>
                                {{ $servico->nome }} — R$ {{ number_format($servico->preco, 2, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="data_hora" class="form-label fw-semibold">Data e Horário</label>
                    <input type="datetime-local" name="data_hora" id="data_hora" value="{{ old('data_hora', \Carbon\Carbon::parse($agendamento->data_hora)->format('Y-m-d\TH:i')) }}" class="form-control bg-dark text-light border-secondary" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select bg-dark text-light border-secondary" required>
                        <option value="pendente" {{ old('status', $agendamento->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status', $agendamento->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="concluido" {{ old('status', $agendamento->status) == 'concluido' ? 'selected' : '' }}>Concluído</option>
                        <option value="cancelado" {{ old('status', $agendamento->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="observacoes" class="form-label fw-semibold">Observações (Opcional)</label>
                    <textarea name="observacoes" id="observacoes" rows="3" class="form-control bg-dark text-light border-secondary">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-gold w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Atualizar Agendamento
                </button>
            </form>
        </div>
    </div>
</div>
@endsection