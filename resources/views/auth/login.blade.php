@extends('layouts.app')

@section('title', 'Entrar — Tríade Digital')

@section('content')
    <div class="login-layout">
        <section class="login-story" aria-labelledby="login-welcome">
            <div class="login-story-content">
                <span class="login-story-icon"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                <p class="eyebrow eyebrow-light">Conexão que transforma</p>
                <h1 id="login-welcome">Uma escola mais próxima, presente e conectada.</h1>
                <p>Acompanhe a rotina escolar em um só lugar, com informação clara para quem ensina, cuida e faz a gestão acontecer.</p>
                <div class="login-story-footer"><i class="bi bi-shield-check" aria-hidden="true"></i> Acesso seguro para a equipe escolar</div>
            </div>
            <span class="login-orbit orbit-one" aria-hidden="true"></span>
            <span class="login-orbit orbit-two" aria-hidden="true"></span>
        </section>

        <section class="login-card" aria-labelledby="login-title">
            <div class="login-card-heading">
                <span class="login-card-mark"><i class="bi bi-person-lock" aria-hidden="true"></i></span>
                <p class="eyebrow">Bem-vindo(a) de volta</p>
                <h2 id="login-title">Acesse sua conta</h2>
                <p>Entre com suas credenciais institucionais.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf
                <div class="mb-3">
                    <label class="form-label required-label" for="email">E-mail institucional</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            placeholder="nome@escola.gov.br"
                            required
                            autofocus
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                    </div>
                    @error('email')
                        <div id="email-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label required-label" for="password">Senha</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-key" aria-hidden="true"></i>
                        <input
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="Digite sua senha"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        >
                    </div>
                    @error('password')
                        <div id="password-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check login-remember">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                    <label class="form-check-label" for="remember">Manter conectado</label>
                </div>

                <button class="btn btn-primary btn-lg w-100 login-submit" type="submit">
                    Entrar no portal <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <p class="login-help"><i class="bi bi-info-circle" aria-hidden="true"></i> Em caso de dificuldade, procure a administração da sua escola.</p>
        </section>
    </div>
@endsection
