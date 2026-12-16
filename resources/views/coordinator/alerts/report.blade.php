@extends('layouts.app')

@section('title', 'Relatório de busca ativa — Tríade Digital')
@section('topbar-title', 'Relatório de busca ativa')

@section('content')
    <div class="page-heading no-print">
        <div>
            <p class="eyebrow">Documento restrito</p>
            <h1>Busca ativa — {{ $alert->student->name }}</h1>
            <p class="page-description">{{ $alert->student->schoolClass->school?->name ?? 'Unidade escolar' }} · {{ $alert->student->schoolClass->name }}</p>
        </div>
        <button class="btn btn-primary" type="button" onclick="window.print()">Imprimir ou salvar em PDF</button>
    </div>
    <section class="panel-card alert-report-card">
        <h2 class="h4">Dados para acompanhamento</h2>
        <dl class="alert-report-details">
            <dt>Estudante</dt>
            <dd>{{ $alert->student->name }}</dd>
            <dt>Responsável cadastrado</dt>
            <dd>{{ $alert->student->guardian_name }}</dd>
            <dt>Contato cadastrado</dt>
            <dd>{{ $alert->student->guardian_phone }}</dd>
            <dt>Turma</dt>
            <dd>{{ $alert->student->schoolClass->name }}</dd>
            <dt>Critério do alerta</dt>
            <dd>Ausência nas três datas mais recentes com chamada registrada</dd>
            <dt>Duração da ausência</dt>
            <dd>
                @if ($alert->days_since_first_absence !== null)
                    {{ $alert->days_since_first_absence }} dias corridos desde a primeira falta registrada, até hoje.
                @else
                    Não foi possível calcular a duração com as datas disponíveis.
                @endif
                Dias corridos não representam dias letivos.
            </dd>
        </dl>
        <h2 class="h4 mt-4">Frequências recentes</h2>
        <ul>
            @forelse ($recentAbsences as $absence)
                <li>{{ $absence->date->format('d/m/Y') }} — ausência registrada</li>
            @empty
                <li>Não há registros disponíveis para este alerta.</li>
            @endforelse
        </ul>
        <h2 class="h4 mt-4">Histórico de busca ativa</h2>
        <ul>
            @forelse ($alert->followups as $followup)
                <li>{{ $followup->contacted_at?->format('d/m/Y H:i') }} · {{ str_replace('_', ' ', ucfirst($followup->action)) }} — {{ $followup->notes }} ({{ $followup->user->name }})</li>
            @empty
                <li>Nenhuma ação registrada.</li>
            @endforelse
        </ul>
        <p class="text-muted">Documento com dados pessoais: manuseie somente em canal institucional autorizado. O portal registra encaminhamentos à assistência social e ao Conselho Tutelar no histórico, mas não transmite notificações ou relatórios a esses serviços; siga o protocolo oficial da rede.</p>
    </section>
@endsection

@push('styles')
    <style>@media print { .app-sidebar, .app-topbar, .no-print, .skip-link { display: none !important; } .app-main-column { margin: 0 !important; } .app-content { padding: 0 !important; } .panel-card { box-shadow: none !important; border: 0 !important; } }</style>
@endpush
