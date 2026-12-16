@extends('layouts.app')

@section('title', 'Escolas e turmas — Tríade Digital')
@section('topbar-title', 'Escolas e turmas')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-buildings" aria-hidden="true"></i> Administração escolar</p>
            <h1>Escolas e turmas</h1>
            <p class="page-description">Cadastre a unidade e vincule turmas a professores para habilitar o diário e a segmentação.</p>
        </div>
    </div>

    @if (auth()->user()->hasGlobalSchoolAccess())
        <section class="panel-card mb-4">
            <h2 class="h4">Cadastrar escola</h2>
            <form method="POST" action="{{ route('schools.store') }}" class="row g-3">
                @csrf
                @foreach (['name' => 'Nome da escola', 'municipality' => 'Município', 'region' => 'Região'] as $name => $label)
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="school-{{ $name }}">{{ $label }}</label>
                        <input class="form-control" id="school-{{ $name }}" name="{{ $name }}" maxlength="255" @if (in_array($name, ['name', 'municipality'], true)) required @endif>
                    </div>
                @endforeach
                <div class="col-12 col-md-6">
                    <label class="form-label" for="school-address">Endereço</label>
                    <input class="form-control" id="school-address" name="address" maxlength="255">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="school-phone">Telefone</label>
                    <input class="form-control" id="school-phone" name="phone" type="tel" maxlength="50">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="school-email">E-mail</label>
                    <input class="form-control" id="school-email" name="email" type="email" maxlength="255">
                </div>
                <div class="col-12"><button class="btn btn-primary" type="submit">Cadastrar escola</button></div>
            </form>
        </section>

        <section class="panel-card mb-4">
            <h2 class="h4">Escolas cadastradas</h2>
            <p class="text-muted px-3">A exclusão permanente apaga as turmas, os alunos e os dados associados. Contas institucionais permanecem, mas sem vínculo com a escola.</p>
            <div class="table-responsive">
                <table class="table align-middle">
                    <caption class="visually-hidden">Escolas cadastradas e vínculos associados</caption>
                    <thead><tr><th scope="col">Escola</th><th scope="col">Município</th><th scope="col">Turmas</th><th scope="col">Contas vinculadas</th><th scope="col">Ações</th></tr></thead>
                    <tbody>
                        @forelse ($schools as $school)
                            <tr>
                                <th scope="row">{{ $school->name }}</th>
                                <td>{{ $school->municipality }}</td>
                                <td>{{ $school->classes_count }}</td>
                                <td>{{ $school->users_count }}</td>
                                <td>
                                    <form method="POST" action="{{ route('schools.destroy', $school) }}" class="d-inline" onsubmit="return confirm('Apagar permanentemente esta escola, suas turmas, alunos e dados associados, incluindo frequências, notas, alertas, conversas e comunicados direcionados? Contas da equipe serão mantidas sem vínculo; contas de responsáveis sem outros alunos serão excluídas. Esta ação é irreversível. Continuar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Excluir escola {{ $school->name }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Nenhuma escola cadastrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if ($unassignedClasses->isNotEmpty() && $schools->isNotEmpty())
            <section class="panel-card mb-4">
                <h2 class="h4">Vincular turma existente a uma escola</h2>
                <p class="text-muted">Use este fluxo para turmas já cadastradas antes da configuração das escolas. Os estudantes e vínculos de professor existentes serão preservados.</p>
                <form method="POST" action="{{ route('schools.classes.assign') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-12 col-md-5">
                        <label class="form-label" for="existing-class">Turma existente</label>
                        <select class="form-select" id="existing-class" name="class_id" required>
                            <option value="">Selecione</option>
                            @foreach ($unassignedClasses as $unassignedClass)
                                <option value="{{ $unassignedClass->id }}">{{ $unassignedClass->name }} — {{ $unassignedClass->year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label" for="existing-class-school">Escola</label>
                        <select class="form-select" id="existing-class-school" name="school_id" required>
                            <option value="">Selecione</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2"><button class="btn btn-outline-primary w-100" type="submit">Vincular turma</button></div>
                </form>
            </section>
        @endif
    @endif

    <section class="panel-card mb-4">
        <h2 class="h4">Vincular equipe à escola</h2>
        <form method="POST" action="{{ route('schools.staff.store') }}" class="row g-3 align-items-end mb-4">
            @csrf
            <div class="col-12 col-md-5">
                <label class="form-label" for="staff-user">Perfil institucional</label>
                <select class="form-select" id="staff-user" name="user_id" required>
                    <option value="">Selecione</option>
                    @foreach ($staffUsers as $staffUser)
                        <option value="{{ $staffUser->id }}">{{ $staffUser->name }} — {{ $staffUser->email }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label class="form-label" for="staff-school">Escola</label>
                <select class="form-select" id="staff-school" name="school_id" required>
                    <option value="">Selecione</option>
                    @foreach ($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2"><button class="btn btn-outline-primary w-100" type="submit">Vincular</button></div>
        </form>

        <h2 class="h4">Cadastrar turma e vincular professor</h2>
        <form method="POST" action="{{ route('schools.classes.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-3">
                <label class="form-label" for="class-name">Turma</label>
                <input class="form-control" id="class-name" name="name" maxlength="255" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label" for="class-year">Ano letivo</label>
                <input class="form-control" id="class-year" name="year" type="number" min="2000" max="2100" value="{{ now()->year }}" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label" for="class-shift">Turno</label>
                <select class="form-select" id="class-shift" name="shift" required>
                    <option value="manha">Manhã</option><option value="tarde">Tarde</option><option value="noite">Noite</option><option value="integral">Integral</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label" for="class-school">Escola</label>
                <select class="form-select" id="class-school" name="school_id" required>
                    <option value="">Selecione</option>
                    @foreach ($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label" for="class-teacher">Professor</label>
                <select class="form-select" id="class-teacher" name="teacher_id" required>
                    <option value="">Selecione</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12"><button class="btn btn-primary" type="submit">Cadastrar turma</button></div>
        </form>
    </section>

    <section class="panel-card">
        <h2 class="h4">Turmas cadastradas</h2>
        @if (auth()->user()->hasGlobalSchoolAccess())
            <p class="text-muted px-3">Excluir uma turma também apaga os alunos e os registros escolares vinculados.</p>
        @endif
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th scope="col">Turma</th><th scope="col">Ano</th><th scope="col">Turno</th><th scope="col">Escola</th><th scope="col">Alunos</th>@if (auth()->user()->hasGlobalSchoolAccess())<th scope="col">Ações</th>@endif</tr></thead>
                <tbody>
                    @forelse ($classes as $schoolClass)
                        <tr>
                            <th scope="row">{{ $schoolClass->name }}</th>
                            <td>{{ $schoolClass->year }}</td>
                            <td>{{ ucfirst($schoolClass->shift) }}</td>
                            <td>{{ $schoolClass->school?->name ?? 'Sem escola' }}</td>
                            <td>{{ $schoolClass->students_count }}</td>
                            @if (auth()->user()->hasGlobalSchoolAccess())
                                <td>
                                    <form method="POST" action="{{ route('schools.classes.destroy', $schoolClass) }}" class="d-inline" onsubmit="return confirm('Apagar permanentemente esta turma e todos os dados associados, incluindo alunos, frequências, notas, alertas, conversas e comunicados direcionados? Contas dos estudantes serão removidas; contas de responsáveis sem outros alunos também serão excluídas. Esta ação é irreversível. Continuar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Excluir turma {{ $schoolClass->name }} — {{ $schoolClass->year }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->hasGlobalSchoolAccess() ? 6 : 5 }}" class="text-center text-muted py-4">Nenhuma turma cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
