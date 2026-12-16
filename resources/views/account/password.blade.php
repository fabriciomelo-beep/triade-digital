@extends('layouts.app')

@section('title', 'Atualizar senha — Tríade Digital')
@section('topbar-title', 'Segurança da conta')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-shield-lock" aria-hidden="true"></i> Segurança</p>
            <h1>Atualize sua senha</h1>
            <p class="page-description">
                @if (auth()->user()->must_change_password)
                    Por segurança, altere a senha inicial antes de usar o portal.
                @else
                    Use uma senha exclusiva para proteger sua conta escolar.
                @endif
            </p>
        </div>
    </div>
    <form method="POST" action="{{ route('password.update') }}" class="panel-card" style="max-width: 720px">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="current-password">Senha atual</label>
            <input class="form-control" id="current-password" name="current_password" type="password" autocomplete="current-password" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="new-password">Nova senha</label>
            <input class="form-control" id="new-password" name="password" type="password" autocomplete="new-password" minlength="12" required>
            <div class="form-text">Use pelo menos 12 caracteres e não reutilize senha de outro serviço.</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password-confirmation">Confirme a nova senha</label>
            <input class="form-control" id="password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" id="acknowledge-privacy" name="acknowledge_privacy" type="checkbox" value="1" required>
            <label class="form-check-label" for="acknowledge-privacy">Li o <a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer">aviso de privacidade</a> e os <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer">termos de uso</a>.</label>
        </div>
        <button class="btn btn-primary" type="submit">Atualizar senha e continuar</button>
    </form>
@endsection
