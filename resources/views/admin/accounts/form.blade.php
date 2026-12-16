@extends('layouts.app')

@php($isEditing = $account->exists)

@section('title', ($isEditing ? 'Editar conta' : 'Criar conta') . ' — Tríade Digital')
@section('topbar-title', $isEditing ? 'Editar conta' : 'Criar conta')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-shield-lock" aria-hidden="true"></i> Gestão de acessos</p>
            <h1>{{ $isEditing ? 'Editar conta' : 'Criar conta' }}</h1>
            <p class="page-description">
                {{ $isEditing ? 'Atualize o perfil institucional e o vínculo escolar.' : 'Crie um acesso institucional para a equipe escolar.' }}
            </p>
        </div>
    </div>

    @if (! $isEditing)
        <div class="alert alert-info" role="note">
            A senha temporária será exibida uma única vez após a criação. Contas de estudantes e responsáveis são criadas pelo cadastro do estudante para manter os vínculos corretos.
        </div>
    @endif

    <section class="panel-card p-4" style="max-width: 760px">
        <form method="POST" action="{{ $isEditing ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label" for="account-name">Nome</label>
                <input class="form-control @error('name') is-invalid @enderror" id="account-name" name="name" value="{{ old('name', $account->name) }}" maxlength="255" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="account-email">E-mail</label>
                <input class="form-control @error('email') is-invalid @enderror" id="account-email" name="email" type="email" value="{{ old('email', $account->email) }}" maxlength="255" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="account-role">Perfil</label>
                @if ($isSelf)
                    <input type="hidden" name="role" value="{{ $account->role }}">
                    <input class="form-control" id="account-role" value="{{ $roleLabels[$account->role] }}" disabled>
                @else
                    <select class="form-select @error('role') is-invalid @enderror" id="account-role" name="role" required>
                        @foreach ($roleLabels as $role => $label)
                            <option value="{{ $role }}" @selected(old('role', $account->role ?: 'professor') === $role)>{{ $label }}</option>
                        @endforeach
                    </select>
                @endif
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="account-school">Escola vinculada</label>
                @if ($isSelf)
                    <input type="hidden" name="school_id" value="{{ $account->school_id }}">
                    <input class="form-control" id="account-school" value="{{ $account->school?->name ?? 'Acesso à rede' }}" disabled>
                @else
                    <select class="form-select @error('school_id') is-invalid @enderror" id="account-school" name="school_id">
                        <option value="">Sem vínculo de escola (Gestão ou Administrador)</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) old('school_id', $account->school_id) === (string) $school->id)>{{ $school->name }}</option>
                        @endforeach
                    </select>
                @endif
                @error('school_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Professor, Coordenação, Direção e Secretaria precisam de uma escola vinculada.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit">{{ $isEditing ? 'Salvar alterações' : 'Criar conta' }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.accounts.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
