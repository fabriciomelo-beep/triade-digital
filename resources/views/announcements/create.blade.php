@extends('layouts.app')

@section('title', 'Publicar comunicado — Tríade Digital')
@section('topbar-title', 'Novo comunicado')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-pencil-square" aria-hidden="true"></i> {{ $isTeacher ? 'Área do professor' : 'Secretaria, Coordenação, Direção e Administração' }}</p>
            <h1>Publicar comunicado</h1>
            <p class="page-description">{{ $isTeacher ? 'Envie um aviso para uma das suas turmas.' : 'Secretaria, Coordenação, Direção e Administração podem compartilhar informações com a comunidade escolar.' }}</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('announcements.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar ao mural</a>
    </div>

    <div class="compose-layout">
        <section class="panel-card compose-card">
            <div class="panel-card-heading">
                <div>
                    <p class="eyebrow">{{ $isTeacher ? 'Professor' : 'Secretaria, Coordenação, Direção e Administração' }}</p>
                    <h2>{{ $isTeacher ? 'Avise sua turma' : 'Conte o que a comunidade precisa saber' }}</h2>
                </div>
                <span class="step-number"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
            </div>

            <form method="POST" action="{{ route('announcements.store') }}" class="compose-form">
                @csrf
                <div class="mb-4">
                    <label class="form-label required-label" for="title">Título do comunicado</label>
                    <input class="form-control form-control-lg @error('title') is-invalid @enderror" id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" placeholder="Ex.: Reunião de responsáveis" required aria-describedby="title-help">
                    <div id="title-help" class="form-text">Use um título curto e fácil de localizar.</div>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label required-label" for="content">Mensagem</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="8" maxlength="10000" placeholder="Escreva a informação com clareza e objetividade..." required aria-describedby="content-help">{{ old('content') }}</textarea>
                    <div id="content-help" class="form-text">Você pode incluir data, horário, local e orientações importantes.</div>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label {{ $isTeacher ? 'required-label' : '' }}" for="target_class_id">{{ $isTeacher ? 'Turma' : 'Turma específica (opcional)' }}</label>
                    <select class="form-select @error('target_class_id') is-invalid @enderror" id="target_class_id" name="target_class_id" aria-describedby="audience-help" @required($isTeacher)>
                        @unless ($isTeacher)
                            <option value="">Todas as turmas</option>
                        @else
                            <option value="">Selecione uma das suas turmas</option>
                        @endunless
                        @foreach ($classes as $schoolClass)
                            <option value="{{ $schoolClass->id }}" @selected(old('target_class_id') == $schoolClass->id)>
                                {{ $schoolClass->name }} — {{ $schoolClass->year }}
                            </option>
                        @endforeach
                    </select>
                    @error('target_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @unless ($isTeacher)
                <div class="mb-4">
                    <label class="form-label" for="target_school_id">Escola específica (opcional)</label>
                    <select class="form-select @error('target_school_id') is-invalid @enderror" id="target_school_id" name="target_school_id">
                        <option value="">Não selecionar escola</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id }}" @selected(old('target_school_id') == $school->id)>{{ $school->name }} — {{ $school->municipality }}</option>
                        @endforeach
                    </select>
                    @error('target_school_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="target_student_id">Aluno específico (opcional)</label>
                    <select class="form-select @error('target_student_id') is-invalid @enderror" id="target_student_id" name="target_student_id">
                        <option value="">Não selecionar aluno</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('target_student_id') == $student->id)>{{ $student->name }} — {{ $student->schoolClass->name }}</option>
                        @endforeach
                    </select>
                    @error('target_student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @endunless
                    <div id="audience-help" class="form-text">{{ $isTeacher ? 'O aviso ficará visível para os alunos e responsáveis da turma selecionada.' : 'Selecione no máximo um destino específico. Sem seleção, o comunicado será geral para a comunidade escolar.' }}</div>
                    @error('audience')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                <div class="compose-actions">
                    <a class="btn btn-light" href="{{ route('announcements.index') }}">Cancelar</a>
                    <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Publicar comunicado</button>
                </div>
            </form>
        </section>

        <aside class="compose-aside">
            <div class="compose-tip">
                <span><i class="bi bi-lightbulb" aria-hidden="true"></i></span>
                <h2>Uma boa comunicação</h2>
                <ul>
                    <li>Começa com o que é mais importante.</li>
                    <li>Informa claramente datas e prazos.</li>
                    <li>Usa uma linguagem respeitosa e acolhedora.</li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
