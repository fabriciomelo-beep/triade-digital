@extends('layouts.app')

@section('title', 'Senha temporária — Tríade Digital')
@section('topbar-title', 'Senha temporária')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-shield-check" aria-hidden="true"></i> Credencial temporária</p>
            <h1>Senha temporária gerada</h1>
            <p class="page-description">Credencial temporária para {{ $account->name }}. Copie-a agora; ela não será exibida novamente.</p>
        </div>
    </div>

    <section class="panel-card" style="max-width: 720px">
        <div class="mb-3">
            <span class="form-label d-block">Conta</span>
            <strong>{{ $account->email }}</strong>
        </div>
        <div class="mb-4">
            <label class="form-label" for="temporary-password">Senha temporária</label>
            <input class="form-control" id="temporary-password" type="text" value="{{ $temporaryPassword }}" readonly autocomplete="off" spellcheck="false">
        </div>
        <div class="alert alert-info" role="note">
            A pessoa deverá usar esta senha para entrar e trocá-la antes de acessar o portal. As sessões anteriores e os tokens de API da conta foram revogados.
        </div>
        <a class="btn btn-primary" href="{{ route('admin.accounts.index') }}">Voltar às contas</a>
    </section>
@endsection
