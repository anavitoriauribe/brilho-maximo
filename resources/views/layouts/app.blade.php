<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brilho Máximo - Estética Automotiva</title>
    <!-- Bootstrap 5 + Ícones + Fonte Barlow Condensed / Inter para visual automotivo -->
     <!-- Favicon salvo na pasta public/ -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Paleta inspirada na referência: Fundo escuro + Amarelo Ouro */
        :root {
            --bg-dark: #111319;
            --bg-card: #1B1E28;
            --bg-card-hover: #232734;
            --gold: #F5B800;
            --gold-hover: #D9A300;
        }
        body {
            font-family: 'Barlow', sans-serif;
            background-color: var(--bg-dark);
            color: #F3F4F6;
        }
        .text-gold { color: var(--gold) !important; }
        .bg-gold { background-color: var(--gold) !important; color: #111319 !important; }
        .bg-card-dark { background-color: var(--bg-card) !important; border: 1px solid #2A2E3D; }

        .btn-gold {
            background-color: var(--gold);
            color: #111319;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }
        .btn-gold:hover {
            background-color: var(--gold-hover);
            color: #111319;
        }
        .nav-link { font-weight: 600; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 0.5px; }
        .nav-link.active { color: var(--gold) !important; }
    </style>
</head>
<body>

    <!-- Barra superior de informações (estilo a topbar da imagem) -->
    <div class="border-bottom border-secondary border-opacity-25 py-2 small text-secondary d-none d-md-block" style="background-color: #0B0D12;">
        <div class="container d-flex justify-content-between">
            <div>
                <i class="bi bi-geo-alt-fill text-gold me-1"></i> Estética Automotiva Premium
                <span class="mx-3">|</span>
                <i class="bi bi-telephone-fill text-gold me-1"></i> (19) 99999-0000
            </div>
            <div>
                <i class="bi bi-clock-fill text-gold me-1"></i> Seg - Sáb: 08:00 - 18:00
            </div>
        </div>
    </div>

    <!-- Menu principal compartilhado (Você + Evelyn) -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3 sticky-top" style="background-color: #111319; border-bottom: 1px solid #222634;">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('servicos.index') }}">
                <i class="bi bi-car-front-fill text-gold fs-3"></i>
                <span>BRILHO <span class="text-gold">MÁXIMO</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
               <!-- Links de navegação de todos os módulos -->
            <ul class="navbar-nav mx-auto gap-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('servicos.*') ? 'active' : '' }}" href="{{ route('servicos.index') }}">Serviços</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}">Clientes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('veiculos.*') ? 'active' : '' }}" href="{{ route('veiculos.index') }}">Veículos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('agendamentos.*') ? 'active' : '' }}" href="{{ route('agendamentos.index') }}">Agendamentos</a>
                </li>
            </ul>

                <a href="{{ route('servicos.create') }}" class="btn btn-gold px-3 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Novo Serviço
                </a>
            </div>
        </div>
    </nav>

    <!-- Alertas de feedback (sucesso ao salvar/editar/excluir) -->
    <div class="container mt-3">
        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Conteúdo específico de cada tela -->
    <main>
        @yield('conteudo')
    </main>

    <!-- Rodapé simples -->
    <footer class="text-center text-secondary py-4 mt-5 border-top border-secondary border-opacity-25 small">
        Brilho Máximo &copy; {{ date('Y') }} - Sistema de Gestão e Estética Automotiva
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>