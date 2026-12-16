@extends('layouts.app')

@section('title', 'Painel inicial — Tríade Digital')
@section('topbar-title', 'Painel inicial')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-sunrise" aria-hidden="true"></i> {{ $roleTitle }}</p>
            <h1>Olá, {{ auth()->user()->name }}</h1>
            <p class="page-description">Acompanhe as informações mais importantes da sua rotina escolar.</p>
        </div>
        <div class="page-heading-actions">
            @if (auth()->user()->role === 'professor')
                <a class="btn btn-success" href="{{ route('attendance.index') }}"><i class="bi bi-journal-check" aria-hidden="true"></i> Fazer chamada</a>
                <a class="btn btn-primary" href="{{ route('announcements.create') }}"><i class="bi bi-megaphone" aria-hidden="true"></i> Publicar aviso</a>
            @elseif (in_array(auth()->user()->role, ['secretaria', 'direcao', 'coordenacao', 'administrador'], true) && (auth()->user()->school_id || auth()->user()->hasGlobalSchoolAccess()))
                <a class="btn btn-primary" href="{{ route('announcements.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo comunicado</a>
            @else
                <a class="btn btn-primary" href="{{ route('announcements.index') }}"><i class="bi bi-megaphone" aria-hidden="true"></i> Ver comunicados</a>
            @endif
        </div>
    </div>

    @if (in_array(auth()->user()->role, ['secretaria', 'direcao', 'coordenacao'], true) && ! auth()->user()->school_id)
        <div class="alert alert-warning" role="status">
            Sua conta ainda não está vinculada a uma escola. Solicite à Gestão o vínculo para publicar comunicados.
        </div>
    @endif

    <section class="row g-3 dashboard-stats" aria-label="Resumo do painel">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 {{ count($stats) > 3 ? 'col-xl-3' : 'col-xl-4' }}">
                <article class="stat-card h-100">
                    <div class="stat-icon stat-icon-{{ $stat['tone'] }}"><i class="bi {{ $stat['icon'] }}" aria-hidden="true"></i></div>
                    <div>
                        <p>{{ $stat['label'] }}</p>
                        <strong>{{ number_format($stat['value']) }}</strong>
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    @if (auth()->user()->role === 'professor')
        <section class="content-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Acesso rápido</p>
                    <h2>Minhas turmas</h2>
                </div>
                <a class="text-link" href="{{ route('attendance.index') }}">Abrir diário <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            @if ($classes->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-building" aria-hidden="true"></i></span>
                    <h3>Nenhuma turma vinculada</h3>
                    <p>Peça à administração para associar sua conta às turmas antes de registrar a chamada.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($classes as $schoolClass)
                        <div class="col-12 col-md-6 col-xl-4">
                            <a class="class-card" href="{{ route('attendance.index', ['class_id' => $schoolClass->id]) }}">
                                <span class="class-card-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                                <span class="class-card-copy">
                                    <strong>{{ $schoolClass->name }}</strong>
                                    <small>{{ $schoolClass->year }} · {{ ucfirst($schoolClass->shift) }}</small>
                                </span>
                                <span class="class-card-count">{{ $schoolClass->active_students_count }} alunos</span>
                                <i class="bi bi-arrow-up-right class-card-arrow" aria-hidden="true"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if (auth()->user()->role === 'coordenacao')
        <section class="content-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow eyebrow-danger">Acompanhamento prioritário</p>
                    <h2>Alertas de evasão recentes</h2>
                </div>
                <a class="text-link" href="{{ route('coordinator.alerts.index') }}">Ver painel <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            @if ($recentAlerts->isEmpty())
                <div class="empty-state empty-state-success">
                    <span class="empty-state-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                    <h3>Tudo em dia</h3>
                    <p>Não há alertas de evasão em aberto neste momento.</p>
                </div>
            @else
                <div class="alert-preview-list">
                    @foreach ($recentAlerts as $alert)
                        <a class="alert-preview" href="{{ route('coordinator.alerts.index') }}">
                            <span class="alert-preview-icon"><i class="bi bi-exclamation-lg" aria-hidden="true"></i></span>
                            <span class="alert-preview-copy">
                                <strong>{{ $alert->student->name }}</strong>
                                <small>{{ $alert->student->schoolClass->name }} · {{ $alert->description }}</small>
                            </span>
                            <span class="alert-preview-date">{{ $alert->created_at->format('d/m/Y') }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if (in_array(auth()->user()->role, ['responsavel', 'aluno'], true))
                <section class="content-section">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">Acesso da comunidade</p>
                            <h2>O que você precisa hoje?</h2>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary" href="{{ route('students.portal') }}"><i class="bi bi-card-checklist" aria-hidden="true"></i> Consultar boletim e frequência</a>
                        <a class="btn btn-outline-primary" href="{{ route('announcements.index') }}"><i class="bi bi-megaphone" aria-hidden="true"></i> Ler comunicados</a>
                        @if (auth()->user()->role === 'responsavel')
                            <a class="btn btn-outline-primary" href="{{ route('chat.index') }}"><i class="bi bi-chat-dots" aria-hidden="true"></i> Falar com a escola</a>
                        @else
                            <a class="btn btn-outline-primary" href="{{ route('forum.index') }}"><i class="bi bi-chat-square-text" aria-hidden="true"></i> Fórum de estudos</a>
                        @endif
                    </div>
                </section>
            @endif
        </section>
    @endif

    <section class="content-section announcements-section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Informação institucional</p>
                <h2>Comunicados recentes</h2>
            </div>
            <div class="section-heading-action">
                <a class="btn btn-outline-primary" href="{{ route('announcements.index') }}">
                    <i class="bi bi-megaphone" aria-hidden="true"></i>
                    Abrir mural
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        @if ($recentAnnouncements->isEmpty())
            <div class="empty-state">
                <span class="empty-state-icon"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                <h3>Nenhum comunicado ainda</h3>
                <p>Os avisos da escola aparecerão aqui assim que forem publicados.</p>
            </div>
        @else
            <div class="row g-3">
                @foreach ($recentAnnouncements as $announcement)
                    <div class="col-12 col-lg-4">
                        <article class="news-preview h-100">
                            <div class="news-preview-meta">
                                <span class="news-tag"><i class="bi bi-broadcast" aria-hidden="true"></i> Comunicado</span>
                                <time datetime="{{ $announcement->created_at->toIso8601String() }}">{{ $announcement->created_at->format('d/m') }}</time>
                            </div>
                            <h3>{{ $announcement->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($announcement->content, 130) }}</p>
                            <span class="news-preview-author">{{ $announcement->user->name }}</span>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
