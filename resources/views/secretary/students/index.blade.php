@extends('layouts.app')

@section('title', 'Matrículas e responsáveis — Tríade Digital')
@section('topbar-title', 'Alunos e responsáveis')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-person-vcard" aria-hidden="true"></i> Secretaria escolar</p>
            <h1>Alunos e responsáveis</h1>
            <p class="page-description">Mantenha os dados de matrícula e as permissões de acesso familiar atualizados.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('secretary.students.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> Cadastrar aluno</a>
    </div>

    <section class="panel-card">
        <form method="GET" action="{{ route('secretary.students.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-12 col-md-4">
                <label class="form-label" for="class-filter">Filtrar por turma</label>
                <select class="form-select" id="class-filter" name="class_id">
                    <option value="">Todas as turmas</option>
                    @foreach ($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" @selected(request('class_id') == $schoolClass->id)>{{ $schoolClass->name }} — {{ $schoolClass->year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label class="form-label" for="student-search">Buscar aluno, responsável ou contato</label>
                <input class="form-control" id="student-search" name="search" type="search" value="{{ request('search') }}" maxlength="100" placeholder="Nome, telefone ou e-mail">
            </div>
            <div class="col-12 col-md-3"><button class="btn btn-outline-primary w-100" type="submit">Filtrar</button></div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <caption class="visually-hidden">Alunos cadastrados e dados de contato do responsável principal</caption>
                <thead><tr><th scope="col">Aluno</th><th scope="col">Turma</th><th scope="col">Responsável</th><th scope="col">Conta familiar</th><th scope="col">Situação</th><th scope="col">Ações</th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <th scope="row">{{ $student->name }}</th>
                            <td>{{ $student->schoolClass->name }}</td>
                            <td>
                                {{ $student->guardian_name }}<br>
                                <small>Telefone: {{ $student->guardian_phone }}</small><br>
                                <small>E-mail: {{ $student->guardian_email ?: 'Não informado' }}</small>
                            </td>
                            <td>{{ $student->guardians->first()?->email ?? 'Não vinculada' }}</td>
                            <td><span class="badge {{ $student->status === 'ativo' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($student->status) }}</span></td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('secretary.students.edit', $student) }}">Editar cadastro</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('students.report-card', $student) }}">Boletim</a>
                                @if (in_array(auth()->user()->role, ['secretaria', 'administrador'], true))
                                    <form method="POST" action="{{ route('secretary.students.destroy', $student) }}" class="d-inline" onsubmit="return confirm('Excluir permanentemente este aluno? Esta ação não poderá ser desfeita.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Excluir cadastro de {{ $student->name }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhum aluno encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $students->links() }}
    </section>
@endsection
