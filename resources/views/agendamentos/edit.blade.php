@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-card-dark shadow p-4">
                <h3 class="fw-bold mb-1">Editar <span class="text-gold">Agendamento</span></h3>
                <p class="text-secondary small mb-4">Altere horário, serviço ou status do atendimento.</p>

                <!-- Formulário de edição de agendamento -->
                <form action="{{ route('agendamentos.update', $agendamento->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Cliente *</label>
                            <select name="cliente_id" class="form-select bg-dark border-secondary text-white" required>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ old('cliente_id', $agendamento->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Veículo *</label>
                            <select name="veiculo_id" class="form-select bg-dark border-secondary text-white" required>
                                @foreach($veiculos as $veiculo)
                                    <option value="{{ $veiculo->id }}" {{ old('veiculo_id', $agendamento->veiculo_id) == $veiculo->id ? 'selected' : '' }}>
                                        {{ $veiculo->placa }} - {{ $veiculo->modelo }} ({{ $veiculo->cliente->nome }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Serviço *</label>
                            <select name="servico_id" class="form-select bg-dark border-secondary text-white" required>
                                @foreach($servicos as $servico)
                                    <option value="{{ $servico->id }}" {{ old('servico_id', $agendamento->servico_id) == $servico->id ? 'selected' : '' }}>
                                        {{ $servico->nome }} — R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Data e Hora *</label>
                            <input type="datetime-local" name="data_hora" class="form-control bg-dark border-secondary text-white" value="{{ old('data_hora', \Carbon\Carbon::parse($agendamento->data_hora)->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status *</label>
                        <select name="status" class="form-select bg-dark border-secondary text-white" required>
                            <option value="pendente" {{ old('status', $agendamento->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                            <option value="em_andamento" {{ old('status', $agendamento->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="concluido" {{ old('status', $agendamento->status) == 'concluido' ? 'selected' : '' }}>Concluído</option>
                            <option value="cancelado" {{ old('status', $agendamento->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Observações (Opcional)</label>
                        <textarea name="observacoes" rows="3" class="form-control bg-dark border-secondary text-white">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('agendamentos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-gold px-4">Atualizar Agendamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection