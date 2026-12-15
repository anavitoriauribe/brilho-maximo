@extends('layouts.app')

@section('conteudo')
<div class="container py-5">
    <div class="card bg-card-dark rounded-0 shadow-lg mx-auto" style="max-width: 620px;">
        <div class="card-header bg-transparent border-secondary border-opacity-25 p-4">
            <span class="text-gold small fw-bold text-uppercase">Novo Registro</span>
            <h3 class="mb-0 fw-bold text-white">Cadastrar Serviço</h3>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('servicos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nome do Serviço *</label>
                    <input type="text" name="nome" class="form-control bg-dark border-secondary text-white" placeholder="Ex: Polimento Técnico + Vitrificação" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descrição (opcional)</label>
                    <textarea name="descricao" class="form-control bg-dark border-secondary text-white" rows="3" placeholder="Detalhes do que está incluso no pacote..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Preço (R$) *</label>
                        <input type="number" step="0.01" name="preco" class="form-control bg-dark border-secondary text-white" placeholder="120.00" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Duração (minutos) *</label>
                        <input type="number" name="duracao_minutos" class="form-control bg-dark border-secondary text-white" value="60" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('servicos.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                    <button type="submit" class="btn btn-gold px-4">Salvar Serviço</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection