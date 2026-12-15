@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card bg-card-dark shadow p-4">
                <h3 class="fw-bold mb-1">Editar <span class="text-gold">Veículo</span></h3>
                <p class="text-secondary small mb-4">Atualize os dados do automóvel.</p>

                <!-- Formulário de edição de veículo -->
                <form action="{{ route('veiculos.update', $veiculo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Proprietário (Cliente) *</label>
                        <select name="cliente_id" class="form-select bg-dark border-secondary text-white" required>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id', $veiculo->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nome }} ({{ $cliente->telefone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Placa *</label>
                            <input type="text" name="placa" class="form-control bg-dark border-secondary text-white text-uppercase" value="{{ old('placa', $veiculo->placa) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Marca *</label>
                            <input type="text" name="marca" class="form-control bg-dark border-secondary text-white" value="{{ old('marca', $veiculo->marca) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Modelo *</label>
                            <input type="text" name="modelo" class="form-control bg-dark border-secondary text-white" value="{{ old('modelo', $veiculo->modelo) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Cor</label>
                            <input type="text" name="cor" class="form-control bg-dark border-secondary text-white" value="{{ old('cor', $veiculo->cor) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Ano</label>
                            <input type="number" name="ano" class="form-control bg-dark border-secondary text-white" value="{{ old('ano', $veiculo->ano) }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('veiculos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-gold px-4">Atualizar Veículo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection