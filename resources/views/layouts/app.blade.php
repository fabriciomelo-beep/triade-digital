<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tríade Digital')</title>
    @vite(['resources/css/bootstrap-app.css', 'resources/js/bootstrap-app.js'])
    @stack('styles')
</head>
<body class="{{ auth()->check() ? 'app-body' : 'auth-body' }}">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    @auth
        @php
            $roleLabels = [
                'professor' => 'Professor',
                'coordenacao' => 'Coordenação',
                'direcao' => 'Direção',
                'secretaria' => 'Secretaria',
                'gestao' => 'Gestão',
                'administrador' => 'Administrador',
                'responsavel' => 'Responsável familiar',
                'aluno' => 'Estudante',
            ];
        @endphp

        <div class="app-shell">
            <aside class="app-sidebar d-none d-lg-flex">
                <a class="brand-lockup" href="{{ route('dashboard') }}">
                    <span class="brand-mark"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                    <span>
                        <strong>Tríade Digital</strong>
                        <small>Portal escolar</small>
                    </span>
                </a>

                @include('layouts.partials.sidebar-navigation')

                <div class="sidebar-footer">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <span>Ambiente institucional</span>
                </div>
            </aside>

            <div class="app-main-column">
                <header class="app-topbar">
                    <button class="btn icon-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavigation" aria-controls="mobileNavigation" aria-label="Abrir menu">
                        <i class="bi bi-list" aria-hidden="true"></i>
                    </button>
                    <div class="topbar-context">
                        <span class="topbar-kicker">Portal de acompanhamento escolar</span>
                        <span class="topbar-current">@yield('topbar-title', 'Tríade Digital')</span>
                    </div>
                    <div class="topbar-user">
                        <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="user-details">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ $roleLabels[auth()->user()->role] ?? 'Equipe escolar' }}</small>
                        </span>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('password.edit') }}" aria-label="Alterar senha">
                            <i class="bi bi-key" aria-hidden="true"></i><span class="d-none d-xl-inline ms-1">Senha</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-logout" type="submit" aria-label="Sair da conta"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span class="d-none d-sm-inline">Sair</span></button>
                        </form>
                    </div>
                </header>

                <main id="conteudo" class="app-content">
                    <div class="content-feedback">
                        @if (session('status'))
                            <div class="alert alert-success app-alert" role="status" aria-live="polite">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>{{ session('status') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger app-alert" role="alert">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>{{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger app-alert" role="alert" aria-labelledby="validation-errors">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <div>
                                    <h2 id="validation-errors" class="h6 mb-1">Revise os dados informados</h2>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>

                    @yield('content')
                </main>
            </div>
        </div>

        <div class="offcanvas offcanvas-start mobile-navigation" tabindex="-1" id="mobileNavigation" aria-labelledby="mobileNavigationTitle">
            <div class="offcanvas-header">
                <a class="brand-lockup" href="{{ route('dashboard') }}">
                    <span class="brand-mark"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                    <span><strong id="mobileNavigationTitle">Tríade Digital</strong><small>Portal escolar</small></span>
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar menu"></button>
            </div>
            <div class="offcanvas-body">
                @include('layouts.partials.sidebar-navigation')
            </div>
        </div>
    @else
        <div class="auth-shell">
            <header class="auth-topbar">
                <a class="brand-lockup" href="{{ route('home') }}" aria-label="Tríade Digital — página inicial">
                    <span class="brand-mark"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                    <span><strong>Tríade Digital</strong><small>Portal de acompanhamento escolar</small></span>
                </a>
                <nav class="auth-topbar-actions" aria-label="Navegação pública">
                    <a class="auth-home-link" href="{{ route('home') }}">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i> Página inicial
                    </a>
                    <span class="auth-topbar-note"><i class="bi bi-shield-lock" aria-hidden="true"></i> Acesso institucional</span>
                </nav>
            </header>
            <main id="conteudo" class="auth-content">
                @if (session('status'))
                    <div class="alert alert-success app-alert" role="status" aria-live="polite">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
            <footer class="auth-footer">Tríade Digital <span aria-hidden="true">·</span> Gestão escolar conectada</footer>
        </div>
    @endauth
</body>
</html>
