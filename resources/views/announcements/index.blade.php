@extends('layouts.app')

@section('title', 'Comunicados — Tríade Digital')
@section('topbar-title', 'Comunicados')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-broadcast" aria-hidden="true"></i> Informação institucional</p>
            <h1>Mural de comunicados</h1>
            <p class="page-description">Avisos da escola em um só lugar, com confirmação de leitura vinculada à sua conta.</p>
        </div>
        @if (in_array(auth()->user()->role, ['direcao', 'coordenacao', 'secretaria', 'administrador'], true) && (auth()->user()->school_id || auth()->user()->hasGlobalSchoolAccess()))
            <a class="btn btn-primary" href="{{ route('announcements.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Publicar comunicado</a>
        @endif
    </div>

    <div class="announcement-layout">
        <section class="announcement-feed" aria-label="Feed de comunicados">
            @forelse ($announcements as $announcement)
                <article class="announcement-card" aria-labelledby="announcement-{{ $announcement->id }}">
                    <div class="announcement-card-top">
                        <span class="announcement-type"><i class="bi bi-megaphone" aria-hidden="true"></i> Aviso institucional</span>
                        <time datetime="{{ $announcement->created_at->toIso8601String() }}">{{ $announcement->created_at->format('d/m/Y · H:i') }}</time>
                    </div>
                    <div class="announcement-author">
                        <span class="author-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($announcement->user->name, 0, 1)) }}</span>
                        <span><strong>{{ $announcement->user->name }}</strong><small>Equipe escolar</small></span>
                        @if ($announcement->targetClass)
                            <span class="audience-tag"><i class="bi bi-people" aria-hidden="true"></i> {{ $announcement->targetClass->name }}</span>
                        @elseif ($announcement->targetSchool)
                            <span class="audience-tag"><i class="bi bi-building" aria-hidden="true"></i> {{ $announcement->targetSchool->name }}</span>
                        @elseif ($announcement->targetStudent)
                            <span class="audience-tag"><i class="bi bi-person" aria-hidden="true"></i> {{ $announcement->targetStudent->name }}</span>
                        @else
                            <span class="audience-tag"><i class="bi bi-globe2" aria-hidden="true"></i> Comunidade escolar</span>
                        @endif
                    </div>
                    <div class="announcement-card-body">
                        <h2 id="announcement-{{ $announcement->id }}">{{ $announcement->title }}</h2>
                        <div class="announcement-content">{!! nl2br(e($announcement->content)) !!}</div>
                    </div>
                    <div class="announcement-card-footer">
                        @if (in_array(auth()->user()->role, ['direcao', 'coordenacao', 'gestao', 'administrador'], true))
                            <div class="announcement-engagement" data-announcement-engagement data-engagement-url="{{ route('announcements.engagement', $announcement) }}">
                                @if ($announcement->guardian_audience_count > 0)
                                    <p class="small mb-1" data-engagement-summary>
                                        Responsáveis que confirmaram a leitura: {{ number_format($announcement->guardian_read_count) }} de {{ number_format($announcement->guardian_audience_count) }}
                                        ({{ number_format($announcement->guardian_read_percentage, 1, ',', '.') }}%).
                                    </p>
                                    <div class="progress mb-1" data-engagement-progress role="progressbar"
                                        aria-label="Percentual de responsáveis que confirmaram a leitura"
                                        aria-valuemin="0" aria-valuemax="100"
                                        aria-valuenow="{{ number_format($announcement->guardian_read_percentage, 1, '.', '') }}">
                                        <div class="progress-bar" data-engagement-bar style="width: {{ number_format($announcement->guardian_read_percentage, 1, '.', '') }}%"></div>
                                    </div>
                                @else
                                    <p class="small mb-1" data-engagement-summary>Nenhum responsável ativo e autorizado no público deste comunicado.</p>
                                    <div class="progress mb-1" data-engagement-progress role="progressbar"
                                        aria-label="Percentual de responsáveis que confirmaram a leitura"
                                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" hidden>
                                        <div class="progress-bar" data-engagement-bar style="width: 0%"></div>
                                    </div>
                                @endif
                                <small class="text-muted" data-engagement-status role="status" aria-live="polite">Atualização automática a cada 30 segundos.</small>
                                <small class="text-muted d-block">O indicador mede a leitura confirmada do convite; não registra presença na reunião.</small>
                            </div>
                        @endif
                        @if ($announcement->read_by_current_user)
                            <span class="read-confirmed" role="status"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Leitura confirmada</span>
                        @else
                            <form method="POST" action="{{ route('announcements.confirm-read', $announcement) }}">
                                @csrf
                                <button class="btn btn-outline-primary" type="submit" aria-label="Confirmar que leu o comunicado: {{ $announcement->title }}">
                                    <i class="bi bi-check2-circle" aria-hidden="true"></i> Li e estou ciente
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                    <h2>Nenhum comunicado publicado</h2>
                    <p>Quando a escola compartilhar um novo aviso, ele aparecerá aqui.</p>
                </div>
            @endforelse
            <div class="pagination-wrap">{{ $announcements->links() }}</div>
        </section>

        <aside class="announcement-aside">
            <section class="panel-card communication-note">
                <span class="communication-note-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                <h2>Fique por dentro</h2>
                <p>Confirme a leitura para registrar que o aviso foi visto pela sua conta.</p>
                <a class="text-link" href="{{ route('forum.index') }}">Conheça o fórum de estudos <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </section>
            <section class="privacy-note">
                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                <p>As confirmações de leitura são vinculadas ao seu acesso institucional.</p>
            </section>
        </aside>
    </div>
@endsection
