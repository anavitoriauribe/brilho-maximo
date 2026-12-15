@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <!-- Cabeçalho e botão de novo cadastro -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-gold text-uppercase fw-bold small">Base de Contatos</span>
            <h2 class="fw-bold mb-0">Clientes Cadastrados</h2>
        </div>
        <a href="{{ route('clientes.create') }}" class="btn btn-gold">
            <i class="bi bi-person-plus-fill me-1"></i> Novo Cliente
        </a>
    </div>

    <!-- Tabela de listagem de clientes -->
    <div class="card bg-card-dark shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-gold text-uppercase small">
                            <th class="ps-4">Nome</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th>Veículos</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $cliente->nome }}</td>
                                <td>{{ $cliente->telefone }}</td>
                                <td class="text-secondary">{{ $cliente->email ?? 'Não informado' }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $cliente->veiculos_count }} veículo(s)</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este cliente também apagará seus veículos e agendamentos. Continuar?')">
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
                                <td colspan="5" class="text-center py-4 text-secondary">Nenhum cliente cadastrado ainda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection