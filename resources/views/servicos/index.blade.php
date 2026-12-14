@extends('layouts.app')

@section('conteudo')
<!-- SEÇÃO HERO (Banner principal estilo a imagem de referência) -->
<section class="position-relative py-5" style="
    background: linear-gradient(90deg, rgba(17,19,25,0.95) 0%, rgba(17,19,25,0.75) 60%, rgba(17,19,25,0.5) 100%),
    url('https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    min-height: 430px;
    display: flex;
    align-items: center;
">
    <div class="container py-4">
        <div class="col-lg-7">
            <span class="text-gold fw-bold text-uppercase small tracking-wider">Cuidado & Alta Performance</span>
            <h1 class="display-4 fw-extrabold text-white mt-2 mb-3" style="font-weight: 800; line-height: 1.1;">
                Estética Automotiva & <span class="text-gold">Detalhamento</span> Premium
            </h1>
            <p class="text-light opacity-75 fs-5 mb-4">
                Gerencie o catálogo de lavagens, polimentos e higienizações do Brilho Máximo com agilidade e precisão.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('servicos.create') }}" class="btn btn-gold btn-lg px-4 py-3">
                    + Cadastrar Serviço
                </a>
                <a href="#catalogo" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                    Ver Catálogo <i class="bi bi-arrow-down-short"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 3 CARDS DE DESTAQUE SOBREPOSTOS (Igual aos 3 blocos abaixo do banner) -->
<section class="container" style="margin-top: -45px; position: relative; z-index: 10;">
    <div class="row g-0 shadow-lg">
        <div class="col-md-4 p-4 bg-card-dark">
            <div class="d-flex align-items-center gap-3 mb-2">
                <i class="bi bi-award-fill text-gold fs-3"></i>
                <h5 class="fw-bold mb-0 text-white">Qualidade & Técnica</h5>
            </div>
            <p class="text-secondary small mb-0">Produtos de ponta e acabamento profissional em cada veículo atendido.</p>
        </div>
        <div class="col-md-4 p-4 bg-gold">
            <div class="d-flex align-items-center gap-3 mb-2">
                <i class="bi bi-lightning-charge-fill fs-3"></i>
                <h5 class="fw-bold mb-0">Gestão Ágil & Integrada</h5>
            </div>
            <p class="small mb-0 fw-medium">Controle completo de serviços, preços e tempo estimado em tempo real.</p>
        </div>
        <div class="col-md-4 p-4 bg-card-dark">
            <div class="d-flex align-items-center gap-3 mb-2">
                <i class="bi bi-shield-check text-gold fs-3"></i>
                <h5 class="fw-bold mb-0 text-white">Garantia de Brilho</h5>
            </div>
            <p class="text-secondary small mb-0">Transparência nos valores e padrão elevado em todos os pacotes.</p>
        </div>
    </div>
</section>

<!-- SEÇÃO CATÁLOGO DE SERVIÇOS (Cards dinâmicos vindos do PostgreSQL) -->
<section id="catalogo" class="container py-5 mt-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
        <div>
            <span class="text-gold fw-bold text-uppercase small">Nossos Serviços</span>
            <h2 class="fw-bold text-white display-6 mb-0">
                Catálogo <span class="text-gold">Brilho Máximo</span>
            </h2>
        </div>
        <p class="text-secondary mb-0 mt-2 mt-md-0">
            Total cadastrado: <strong class="text-white">{{ $servicos->count() }}</strong> serviço(s)
        </p>
    </div>

    <div class="row g-4">
        @forelse($servicos as $servico)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 bg-card-dark rounded-0 shadow position-relative overflow-hidden">
                    <!-- Selo amarelo no canto superior direito (igual à referência) -->
                    <div class="bg-gold px-3 py-2 fw-bold position-absolute top-0 end-0">
                        R$ {{ number_format($servico->preco, 2, ',', '.') }}
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-2 text-gold small fw-semibold">
                            <i class="bi bi-stopwatch me-1"></i> Duração estimada: {{ $servico->duracao_minutos }} min
                        </div>

                        <h4 class="card-title fw-bold text-white mb-2">{{ $servico->nome }}</h4>

                        <p class="card-text text-secondary flex-grow-1">
                            {{ $servico->descricao ?? 'Serviço especializado de estética e cuidado automotivo Brilho Máximo.' }}
                        </p>

                        <!-- Botões de ação (Editar e Excluir) -->
                        <div class="pt-3 mt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                            <a href="{{ route('servicos.edit', $servico) }}" class="text-gold text-decoration-none fw-bold small text-uppercase">
                                <i class="bi bi-pencil-square me-1"></i> Editar
                            </a>

                            <form action="{{ route('servicos.destroy', $servico) }}" method="POST"
                                  onsubmit="return confirm('Tem certeza que deseja excluir o serviço {{ $servico->nome }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger text-decoration-none fw-bold small text-uppercase p-0">
                                    <i class="bi bi-trash me-1"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="bg-card-dark p-5 text-center">
                    <i class="bi bi-car-front text-gold display-4 mb-3 d-block"></i>
                    <h4 class="text-white fw-bold">Nenhum serviço cadastrado ainda</h4>
                    <p class="text-secondary mb-4">Clique no botão abaixo para adicionar o primeiro serviço ao catálogo.</p>
                    <a href="{{ route('servicos.create') }}" class="btn btn-gold px-4 py-2">+ Cadastrar Primeiro Serviço</a>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection