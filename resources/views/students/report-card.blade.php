@extends('layouts.app')

@section('title', 'Boletim escolar — Tríade Digital')
@section('topbar-title', 'Boletim escolar')

@section('content')
    <div class="page-heading no-print">
        <div>
            <p class="eyebrow">Documento escolar</p>
            <h1>Boletim de {{ $student->name }}</h1>
            <p class="page-description">{{ $student->schoolClass->school?->name ?? 'Tríade Digital' }} · {{ $student->schoolClass->name }} · {{ $student->schoolClass->year }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="{{ route('students.report-card.pdf', $student) }}"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Baixar boletim PDF</a>
            <button class="btn btn-outline-primary" type="button" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button>
        </div>
    </div>

    <section class="panel-card">
        @include('students.partials.report-card-content')
        <p class="small text-muted mb-0 no-print">Use <strong>Baixar boletim PDF</strong> para gerar o arquivo ou <strong>Imprimir</strong> para imprimir pelo navegador.</p>
    </section>
@endsection

@push('styles')
    <style>
        @media print {
            .app-sidebar, .app-topbar, .no-print, .skip-link, .app-alert { display: none !important; }
            .app-main-column { margin: 0 !important; }
            .app-content { padding: 0 !important; }
            .panel-card { box-shadow: none !important; border: 0 !important; }
        }
    </style>
@endpush
