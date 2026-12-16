@extends('layouts.app')

@section('title', 'Diário de classe — Tríade Digital')
@section('topbar-title', 'Diário de classe')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-journal-check" aria-hidden="true"></i> Área do professor</p>
            <h1>Diário de classe</h1>
            <p class="page-description">Faça a chamada da turma com poucos cliques. Os alunos começam marcados como presentes.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a class="btn btn-outline-primary" href="{{ route('attendance.journal.index', ['class_id' => $selectedClass?->id, 'date' => $date]) }}"><i class="bi bi-journal-bookmark" aria-hidden="true"></i> Conteúdos, notas e ocorrências</a>
            <span class="secure-chip"><i class="bi bi-shield-check" aria-hidden="true"></i> Turmas vinculadas à sua conta</span>
        </div>
    </div>

    <section class="panel-card attendance-selector">
        <div class="panel-card-heading">
            <div>
                <p class="eyebrow">1 · Selecione a aula</p>
                <h2>Turma e data</h2>
            </div>
            <span class="step-number">01</span>
        </div>

        @if ($classes->isEmpty())
            <div class="inline-notice inline-notice-warning" role="status">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <p>Nenhuma turma está associada à sua conta. Solicite à administração que faça o vínculo para habilitar a chamada.</p>
            </div>
        @else
            <form method="GET" action="{{ route('attendance.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="class_id">Turma</label>
                    <select class="form-select form-select-lg" id="class_id" name="class_id" required>
                        <option value="">Selecione uma turma</option>
                        @foreach ($classes as $schoolClass)
                            <option value="{{ $schoolClass->id }}" @selected($selectedClass?->id === $schoolClass->id)>
                                {{ $schoolClass->name }} — {{ $schoolClass->year }} ({{ $schoolClass->active_students_count }} alunos)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="date">Data da chamada</label>
                    <input class="form-control form-control-lg" id="date" name="date" type="date" value="{{ $date }}" required>
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-primary btn-lg w-100" type="submit">Carregar</button>
                </div>
            </form>
        @endif
    </section>

    @if ($selectedClass)
        <section class="attendance-summary-grid" aria-label="Resumo da chamada" aria-live="polite" aria-atomic="true">
            <article class="attendance-summary-card">
                <span class="attendance-summary-icon summary-icon-neutral"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span><small>Alunos na turma</small><strong>{{ $students->count() }}</strong></span>
            </article>
            <article class="attendance-summary-card">
                <span class="attendance-summary-icon summary-icon-present"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                <span><small>Presentes</small><strong data-count-present>{{ $attendanceCounts['presente'] }}</strong></span>
            </article>
            <article class="attendance-summary-card">
                <span class="attendance-summary-icon summary-icon-absent"><i class="bi bi-x-lg" aria-hidden="true"></i></span>
                <span><small>Ausentes</small><strong data-count-absent>{{ $attendanceCounts['ausente'] }}</strong></span>
            </article>
            <article class="attendance-summary-card">
                <span class="attendance-summary-icon summary-icon-justified"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></span>
                <span><small>Justificadas</small><strong data-count-justified>{{ $attendanceCounts['justificada'] }}</strong></span>
            </article>
        </section>

        <section class="panel-card attendance-roster-panel">
            <div class="panel-card-heading attendance-roster-heading">
                <div>
                    <p class="eyebrow">2 · Registre a frequência</p>
                    <h2>{{ $selectedClass->name }} <span class="heading-subtitle">· {{ \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }}</span></h2>
                </div>
                @if ($students->isNotEmpty())
                    <button class="btn btn-outline-success" type="button" data-mark-all-present>
                        <i class="bi bi-check2-all" aria-hidden="true"></i> Todos presentes
                    </button>
                @endif
            </div>

            @if ($students->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></span>
                    <h3>Nenhum aluno ativo nesta turma</h3>
                    <p>Quando houver alunos cadastrados, eles aparecerão nesta lista.</p>
                </div>
            @else
                <div class="roster-toolbar">
                    <label class="search-control" for="student-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="visually-hidden">Filtrar alunos da lista</span>
                        <input id="student-search" class="form-control" type="search" placeholder="Buscar aluno..." data-student-search>
                    </label>
                    <span class="roster-hint" id="attendance-keyboard-help"><i class="bi bi-lightning-charge" aria-hidden="true"></i> Use Tab para focar a linha ou uma opção do aluno (sem clicar): P = presente, A = ausente, J = justificada.</span>
                </div>
                <p class="inline-notice inline-notice-warning" data-search-empty role="status" hidden>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <span>Nenhum aluno corresponde à busca.</span>
                </p>

                <form method="POST" action="{{ route('attendance.store') }}" id="attendance-form" data-attendance-form>
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                    <input type="hidden" name="date" value="{{ $date }}">

                    <div class="attendance-list">
                        @foreach ($students as $student)
                            <fieldset class="attendance-row" data-attendance-row data-student-name="{{ mb_strtolower($student->name) }}" tabindex="0" aria-describedby="attendance-keyboard-help" aria-keyshortcuts="P A J">
                                <legend class="visually-hidden">Frequência de {{ $student->name }}</legend>
                                <div class="student-identity">
                                    <span class="student-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}</span>
                                    <span><strong>{{ $student->name }}</strong><small>{{ $student->schoolClass->name }}</small></span>
                                </div>
                                <div class="attendance-choices" role="group" aria-label="Situação de {{ $student->name }}">
                                    <input class="btn-check attendance-choice" type="radio" name="attendances[{{ $student->id }}]" id="present-{{ $student->id }}" value="presente" @checked($attendanceStatuses->get($student->id) === 'presente') aria-describedby="attendance-keyboard-help" aria-keyshortcuts="P">
                                    <label class="attendance-choice-label choice-present" for="present-{{ $student->id }}"><i class="bi bi-check-circle" aria-hidden="true"></i><span>Presente</span></label>

                                    <input class="btn-check attendance-choice" type="radio" name="attendances[{{ $student->id }}]" id="absent-{{ $student->id }}" value="ausente" @checked($attendanceStatuses->get($student->id) === 'ausente') aria-describedby="attendance-keyboard-help" aria-keyshortcuts="A">
                                    <label class="attendance-choice-label choice-absent" for="absent-{{ $student->id }}"><i class="bi bi-x-circle" aria-hidden="true"></i><span>Ausente</span></label>

                                    <input class="btn-check attendance-choice" type="radio" name="attendances[{{ $student->id }}]" id="justified-{{ $student->id }}" value="justificada" @checked($attendanceStatuses->get($student->id) === 'justificada') aria-describedby="attendance-keyboard-help" aria-keyshortcuts="J">
                                    <label class="attendance-choice-label choice-justified" for="justified-{{ $student->id }}"><i class="bi bi-file-earmark-check" aria-hidden="true"></i><span>Justificada</span></label>
                                </div>
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="attendance-submit-bar">
                        <p><i class="bi bi-info-circle" aria-hidden="true"></i> Revise a lista antes de salvar. A chamada será vinculada à sua conta.</p>
                        <button class="btn btn-success btn-lg" type="submit"><i class="bi bi-cloud-check" aria-hidden="true"></i> Salvar chamada</button>
                    </div>
                </form>
            @endif
        </section>
    @endif
@endsection
