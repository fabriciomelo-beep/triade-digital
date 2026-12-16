@extends('layouts.app')

@section('title', 'Diário pedagógico — Tríade Digital')
@section('topbar-title', 'Diário pedagógico')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Área do professor</p>
            <h1>Diário pedagógico</h1>
            <p class="page-description">Registre conteúdos, avaliações e ocorrências pedagógicas da turma.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('attendance.index', ['class_id' => $selectedClass?->id, 'date' => $date]) }}">
            <i class="bi bi-check2-square" aria-hidden="true"></i> Abrir chamada
        </a>
    </div>

    <section class="panel-card mb-4">
        <form method="GET" action="{{ route('attendance.journal.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-6">
                <label class="form-label" for="class_id">Turma</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">Selecione uma turma</option>
                    @foreach ($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" @selected($selectedClass?->id === $schoolClass->id)>{{ $schoolClass->name }} — {{ $schoolClass->year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="date">Data</label>
                <input class="form-control" id="date" name="date" type="date" value="{{ $date }}" required>
            </div>
            <div class="col-12 col-md-2"><button class="btn btn-primary w-100" type="submit">Carregar</button></div>
        </form>
    </section>

    @if ($selectedClass)
        <div class="row g-4">
            <div class="col-12 col-xl-6">
                <section class="panel-card h-100">
                    <h2 class="h4">Conteúdo da aula</h2>
                    <form method="POST" action="{{ route('attendance.journal.contents.store') }}" class="vstack gap-3">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <div>
                            <label class="form-label" for="content-subject">Componente curricular</label>
                            <input class="form-control" id="content-subject" name="subject" maxlength="120" required>
                        </div>
                        <div>
                            <label class="form-label" for="content-title">Título</label>
                            <input class="form-control" id="content-title" name="title" maxlength="255" required>
                        </div>
                        <div>
                            <label class="form-label" for="content-description">Conteúdo e atividades</label>
                            <textarea class="form-control" id="content-description" name="description" rows="3" maxlength="5000" required></textarea>
                        </div>
                        <button class="btn btn-primary align-self-start" type="submit">Salvar conteúdo</button>
                    </form>
                    <hr>
                    <ul class="list-group list-group-flush">
                        @forelse ($contents as $content)
                            <li class="list-group-item px-0">
                                <strong>{{ $content->subject }} · {{ $content->title }}</strong>
                                <p class="mb-0">{{ $content->description }}</p>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted">Nenhum conteúdo registrado nesta data.</li>
                        @endforelse
                    </ul>
                </section>
            </div>

            <div class="col-12 col-xl-6">
                <section class="panel-card h-100">
                    <h2 class="h4">Registrar avaliação</h2>
                    <form method="POST" action="{{ route('attendance.journal.grades.store') }}" class="vstack gap-3">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <div>
                            <label class="form-label" for="grade-student">Aluno</label>
                            <select class="form-select" id="grade-student" name="student_id" required>
                                <option value="">Selecione</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="grade-subject">Componente</label>
                                <input class="form-control" id="grade-subject" name="subject" maxlength="120" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="grade-value">Nota (0 a 10)</label>
                                <input class="form-control" id="grade-value" name="grade" type="number" min="0" max="10" step="0.01" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label" for="grade-assessment">Avaliação</label>
                            <input class="form-control" id="grade-assessment" name="assessment" maxlength="255" required>
                        </div>
                        <button class="btn btn-primary align-self-start" type="submit">Salvar nota</button>
                    </form>
                    <hr>
                    <h3 class="h6">Notas recentes</h3>
                    <ul class="list-group list-group-flush">
                        @forelse ($grades as $grade)
                            <li class="list-group-item px-0">{{ $grade->student->name }} · {{ $grade->subject }} — {{ $grade->assessment }}: <strong>{{ number_format((float) $grade->grade, 2, ',', '.') }}</strong></li>
                        @empty
                            <li class="list-group-item px-0 text-muted">Nenhuma nota registrada.</li>
                        @endforelse
                    </ul>
                </section>
            </div>

            <div class="col-12">
                <section class="panel-card">
                    <h2 class="h4">Ocorrência pedagógica</h2>
                    <p class="text-muted">Registre fatos relacionados à participação, aprendizagem ou convivência. Evite inserir dados pessoais sensíveis.</p>
                    <form method="POST" action="{{ route('attendance.journal.occurrences.store') }}" class="row g-3 align-items-end">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="occurrence-student">Aluno</label>
                            <select class="form-select" id="occurrence-student" name="student_id" required>
                                <option value="">Selecione</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="occurrence-type">Tipo</label>
                            <select class="form-select" id="occurrence-type" name="type" required>
                                <option value="participacao">Participação</option>
                                <option value="aprendizagem">Aprendizagem</option>
                                <option value="convivencia">Convivência</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="occurrence-description">Registro</label>
                            <textarea class="form-control" id="occurrence-description" name="description" rows="2" maxlength="3000" required></textarea>
                        </div>
                        <div class="col-12 col-md-2"><button class="btn btn-outline-primary w-100" type="submit">Registrar</button></div>
                    </form>
                    @if ($occurrences->isNotEmpty())
                        <hr>
                        <ul class="list-group list-group-flush">
                            @foreach ($occurrences as $occurrence)
                                <li class="list-group-item px-0"><strong>{{ $occurrence->student->name }} · {{ ucfirst($occurrence->type) }}</strong><br>{{ $occurrence->description }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </div>
    @endif
@endsection
