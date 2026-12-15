@extends('layouts.app')

@section('conteudo')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card bg-card-dark shadow p-4">
                <h3 class="fw-bold mb-1">Novo <span class="text-gold">Cliente</span></h3>
                <p class="text-secondary small mb-4">Cadastre os dados do proprietário do veículo.</p>

                <!-- Formulário de criação de cliente -->
                <form action="{{ route('clientes.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome Completo *</label>
                        <input type="text" name="nome" class="form-control bg-dark border-secondary text-white" value="{{ old('nome') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Telefone / WhatsApp *</label>
                            <input type="text" name="telefone" class="form-control bg-dark border-secondary text-white" placeholder="(19) 99999-9999" value="{{ old('telefone') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">E-mail (Opcional)</label>
                            <input type="email" name="email" class="form-control bg-dark border-secondary text-white" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-gold px-4">Salvar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection