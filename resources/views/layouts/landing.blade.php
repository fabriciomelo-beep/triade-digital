<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Tríade Digital: acompanhamento escolar integrado, comunicação com famílias e busca ativa para prevenir a evasão.')">
    <title>@yield('title', 'Tríade Digital — Gestão escolar conectada')</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    @vite(['resources/css/bootstrap-app.css', 'resources/js/bootstrap-app.js'])
</head>
<body class="landing-body">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    <header class="landing-header">
        <div class="landing-container landing-header-inner">
            <a class="landing-brand" href="{{ route('home') }}" aria-label="Tríade Digital — página inicial">
                <span class="brand-mark"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                <span>
                    <strong>Tríade Digital</strong>
                    <small>Portal de acompanhamento escolar</small>
                </span>
            </a>
            <nav class="landing-header-nav" aria-label="Navegação da página">
                <a href="#funcionalidades">Acompanhamento</a>
                <a href="#depoimentos">Depoimentos</a>
                <a href="#contato">Contato</a>
            </nav>
            <a class="btn btn-primary landing-header-cta" href="{{ route('login') }}">
                Entrar <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
            </a>
        </div>
    </header>

    <main id="conteudo">
        @yield('content')
    </main>

    <footer class="landing-footer">
        <div class="landing-container landing-footer-main">
            <a class="landing-brand landing-footer-brand" href="{{ route('home') }}">
                <span class="brand-mark"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                <span>
                    <strong>Tríade Digital</strong>
                    <small>Gestão escolar conectada</small>
                </span>
            </a>
            <div class="landing-footer-contact" id="contato">
                <strong>Contato</strong>
                <a href="{{ route('login') }}">Acesse o portal para falar com sua escola</a>
            </div>
            <nav class="landing-legal-links" aria-label="Links institucionais">
                <a href="{{ route('terms') }}">Termos de Uso</a>
                <a href="{{ route('privacy') }}">Privacidade e LGPD</a>
            </nav>
            <p class="landing-copyright">© {{ now()->year }} Grupo Tríade Digital. Todos os direitos reservados.</p>
        </div>
        <div class="landing-container landing-legal-note">Esta demonstração não substitui documentos jurídicos aprovados pela rede de ensino.</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js" defer></script>
    <script>
        let landingAnimationsInitialized = false;

        const initializeLandingAnimations = () => {
            if (landingAnimationsInitialized || typeof window.AOS === 'undefined') {
                return;
            }

            landingAnimationsInitialized = true;
            window.AOS.init({
                duration: 650,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60,
                disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            });
        };

        if (document.readyState === 'complete') {
            initializeLandingAnimations();
        } else {
            window.addEventListener('load', initializeLandingAnimations, { once: true });
        }
    </script>
</body>
</html>
