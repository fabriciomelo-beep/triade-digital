@extends('layouts.app')

@section('title', 'Contas e senhas — Tríade Digital')
@section('topbar-title', 'Contas e senhas')

@section('content')
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <p class="eyebrow"><i class="bi bi-shield-lock" aria-hidden="true"></i> Gestão de acessos</p>
            <h1>Contas e senhas</h1>
            <p class="page-description">Gerencie os acessos da equipe escolar e dos alunos; responsáveis aparecem vinculados ao cadastro do aluno.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.accounts.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Criar conta
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->has('is_active'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('is_active') }}</div>
    @endif

    <div class="alert alert-warning" role="note">
        Senhas temporárias são exibidas uma única vez. Entregue-as por um canal privado; a pessoa deverá criar uma nova senha no próximo acesso.
    </div>

    <section class="panel-card">
        <form method="GET" action="{{ route('admin.accounts.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-12 col-lg-5">
                <label class="form-label" for="account-search">Buscar conta</label>
                <input class="form-control" id="account-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Nome ou e-mail">
            </div>
            <div class="col-12 col-md-5 col-lg-3">
                <label class="form-label" for="account-role">Filtrar por perfil</label>
                <select class="form-select" id="account-role" name="role">
                    <option value="">Todos os perfis</option>
                    @foreach ($roleLabels as $role => $label)
                        <option value="{{ $role }}" @selected($selectedRole === $role)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5 col-lg-3">
                <label class="form-label" for="account-status">Situação</label>
                <select class="form-select" id="account-status" name="status">
                    <option value="">Todas</option>
                    <option value="active" @selected($selectedStatus === 'active')>Ativas</option>
                    <option value="inactive" @selected($selectedStatus === 'inactive')>Inativas</option>
                </select>
            </div>
            <div class="col-12 col-md-2 col-lg-1">
                <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <caption class="visually-hidden">Contas de usuários</caption>
                <thead>
                    <tr>
                        <th scope="col">Conta</th>
                        <th scope="col">Perfil</th>
                        <th scope="col">Escola vinculada</th>
                        <th scope="col">Situação</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                @php
                    $currentPageAccounts = $accounts->getCollection();
                    $accountGroups = [
                        'Equipe escolar' => $currentPageAccounts->reject(
                            fn ($account) => $account->role === 'aluno',
                        ),
                        'Alunos e responsáveis' => $currentPageAccounts->filter(
                            fn ($account) => $account->role === 'aluno',
                        ),
                    ];
                @endphp
                <tbody>
                    @if ($accounts->isEmpty())
                        <tr><td colspan="5" class="text-muted">Nenhuma conta encontrada.</td></tr>
                    @else
                        @foreach ($accountGroups as $groupLabel => $groupAccounts)
                            @if ($groupAccounts->isNotEmpty())
                                <tr class="account-group-row">
                                    <th scope="row" colspan="5">{{ $groupLabel }}</th>
                                </tr>
                                @foreach ($groupAccounts as $account)
                                    <tr>
                                        <th scope="row">
                                            {{ $account->name }}
                                            <span class="d-block small text-muted">{{ $account->email }}</span>
                                            @if ($account->role === 'aluno')
                                                <span class="d-block small text-muted">
                                                    Responsável: {{ $account->studentProfile?->guardians->pluck('name')->join(', ') ?: $account->studentProfile?->guardian_name ?: 'Não informado' }}
                                                </span>
                                            @endif
                                        </th>
                                        <td>{{ $roleLabels[$account->role] ?? $account->role }}</td>
                                        <td>{{ $account->school?->name ?? '—' }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $account->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                {{ $account->is_active ? 'Ativa' : 'Inativa' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                @if (array_key_exists($account->role, $managedRoleLabels))
                                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.accounts.edit', $account) }}">Editar</a>
                                                @else
                                                    <span class="small text-muted">Gerenciada no cadastro do estudante</span>
                                                @endif

                                                @if ($account->is(auth()->user()))
                                                    <span class="small text-muted">Conta atual</span>
                                                @else
                                                    <form method="POST" action="{{ route('admin.accounts.password.reset', $account) }}" onsubmit="return confirm('Gerar uma nova senha temporária? As sessões e os tokens atuais serão revogados.');">
                                                        @csrf
                                                        <button class="btn btn-outline-warning btn-sm" type="submit">Redefinir senha</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.accounts.status', $account) }}" onsubmit="return confirm('{{ $account->is_active ? 'Desativar' : 'Ativar' }} esta conta?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="is_active" value="{{ $account->is_active ? '0' : '1' }}">
                                                        <button class="btn btn-outline-danger btn-sm" type="submit">
                                                            {{ $account->is_active ? 'Desativar' : 'Ativar' }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="panel-card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>{{ $accounts->total() }} {{ $accounts->total() === 1 ? 'conta encontrada' : 'contas encontradas' }}</span>
            <span class="small text-muted">Senhas temporárias são exibidas uma única vez.</span>
            {{ $accounts->links() }}
        </div>
    </section>
@endsection
