@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <!-- Cabeçalho e botão de novo cadastro -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-gold text-uppercase fw-bold small">Frota Atendida</span>
            <h2 class="fw-bold mb-0">Veículos Cadastrados</h2>
        </div>
        <a href="{{ route('veiculos.create') }}" class="btn btn-gold">
            <i class="bi bi-car-front-fill me-1"></i> Novo Veículo
        </a>
    </div>

    <!-- Tabela de listagem de veículos -->
    <div class="card bg-card-dark shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-gold text-uppercase small">
                            <th class="ps-4">Placa</th>
                            <th>Marca / Modelo</th>
                            <th>Cor / Ano</th>
                            <th>Proprietário</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($veiculos as $veiculo)
                            <tr>
                                <td class="ps-4"><span class="badge bg-gold fw-bold">{{ $veiculo->placa }}</span></td>
                                <td class="fw-bold">{{ $veiculo->marca }} {{ $veiculo->modelo }}</td>
                                <td class="text-secondary">{{ $veiculo->cor ?? '-' }} {{ $veiculo->ano ? '(' . $veiculo->ano . ')' : '' }}</td>
                                <td>{{ $veiculo->cliente->nome }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('veiculos.edit', $veiculo->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('veiculos.destroy', $veiculo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja remover este veículo?')">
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
                                <td colspan="5" class="text-center py-4 text-secondary">Nenhum veículo cadastrado ainda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection