@extends('layouts.app')

@section('title', ($student->exists ? 'Editar cadastro' : 'Cadastrar aluno').' — Tríade Digital')
@section('topbar-title', 'Cadastro escolar')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-person-vcard" aria-hidden="true"></i> Secretaria escolar</p>
            <h1>{{ $student->exists ? 'Editar cadastro' : 'Cadastrar aluno' }}</h1>
            <p class="page-description">Dados e acessos familiares devem ser conferidos com a pessoa responsável pela matrícula.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('secretary.students.index') }}">Voltar à lista</a>
    </div>

    @if ($student->exists)
        <div class="alert alert-info" role="note">
            Ao salvar, o vínculo atual do responsável será substituído para este estudante. As permissões abaixo serão aplicadas ao novo vínculo; a conta antiga só será desativada se não estiver ligada a outros estudantes.
        </div>
    @endif

    <form method="POST" action="{{ $student->exists ? route('secretary.students.update', $student) : route('secretary.students.store') }}" class="panel-card student-management-form">
        @csrf
        @if ($student->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="student-name">Nome do aluno</label>
                <input class="form-control" id="student-name" name="name" value="{{ old('name', $student->name) }}" maxlength="255" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="student-class">Turma</label>
                <select class="form-select" id="student-class" name="class_id" required>
                    <option value="">Selecione</option>
                    @foreach ($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" @selected(old('class_id', $student->class_id) == $schoolClass->id)>{{ $schoolClass->name }} — {{ $schoolClass->year }} · {{ $schoolClass->school?->name ?? 'Escola sem vínculo' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="student-status">Situação da matrícula</label>
                <select class="form-select" id="student-status" name="status" required>
                    <option value="ativo" @selected(old('status', $student->status ?: 'ativo') === 'ativo')>Ativo</option>
                    <option value="inativo" @selected(old('status', $student->status) === 'inativo')>Inativo</option>
                </select>
            </div>
        </div>

        <hr class="my-4">
        <h2 class="h4">Responsável principal</h2>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="guardian-name">Nome</label>
                <input class="form-control" id="guardian-name" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" maxlength="255" required>
            </div>
            <div class="col-12 col-lg-6">
                <label class="form-label" for="guardian-relationship">Vínculo com o aluno</label>
                <input class="form-control" id="guardian-relationship" name="guardian_relationship" value="{{ old('guardian_relationship', $student->guardians->first()?->pivot->relationship ?? 'Responsável') }}" maxlength="80" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="guardian-phone">Telefone de contato</label>
                <input class="form-control" id="guardian-phone" name="guardian_phone" type="tel" value="{{ old('guardian_phone', $student->guardian_phone) }}" maxlength="50" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="guardian-email">E-mail para acesso ao portal</label>
                <input class="form-control" id="guardian-email" name="guardian_email" type="email" value="{{ old('guardian_email', $student->guardian_email) }}" maxlength="255">
                <div class="form-text">Opcional. Este e-mail cria ou vincula uma conta própria do responsável.</div>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="guardian-password">Senha inicial do responsável</label>
                <input class="form-control" id="guardian-password" name="guardian_password" type="password" minlength="8" autocomplete="new-password">
                <div class="form-text">Obrigatória somente ao criar uma conta nova. Combine a entrega por canal seguro.</div>
            </div>
            <div class="col-12 col-md-6 d-flex flex-column justify-content-center gap-2">
                <div class="form-check">
                    <input type="hidden" name="guardian_can_view_records" value="0">
                    <input class="form-check-input" id="guardian-records" name="guardian_can_view_records" type="checkbox" value="1" @checked(old('guardian_can_view_records', $student->guardians->first()?->pivot->can_view_records ?? true))>
                    <label class="form-check-label" for="guardian-records">Pode consultar boletins e frequência</label>
                </div>
                <div class="form-check">
                    <input type="hidden" name="guardian_can_receive_messages" value="0">
                    <input class="form-check-input" id="guardian-messages" name="guardian_can_receive_messages" type="checkbox" value="1" @checked(old('guardian_can_receive_messages', $student->guardians->first()?->pivot->can_receive_messages ?? true))>
                    <label class="form-check-label" for="guardian-messages">Pode receber comunicados e mensagens</label>
                </div>
            </div>
        </div>

        <hr class="my-4">
        <h2 class="h4">Acesso do estudante ao fórum</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="student-email">E-mail escolar</label>
                <input class="form-control" id="student-email" name="student_email" type="email" value="{{ old('student_email', $student->user?->email) }}" maxlength="255">
                <div class="form-text">Opcional. Cria ou vincula uma conta separada para o aluno acessar o fórum.</div>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="student-password">Senha inicial do estudante</label>
                <input class="form-control" id="student-password" name="student_password" type="password" minlength="8" autocomplete="new-password">
                <div class="form-text">Obrigatória somente ao criar uma conta nova. Não use a mesma senha do responsável.</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-light" href="{{ route('secretary.students.index') }}">Cancelar</a>
            <button class="btn btn-primary" type="submit">Salvar cadastro</button>
        </div>
    </form>
@endsection
