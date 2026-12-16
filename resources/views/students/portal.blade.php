@extends('layouts.app')

@section('title', 'Área da família — Tríade Digital')
@section('topbar-title', 'Área da família')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-house-heart" aria-hidden="true"></i> Comunidade escolar</p>
            <h1>{{ auth()->user()->role === 'responsavel' ? 'Estudantes vinculados' : 'Meu acompanhamento escolar' }}</h1>
            <p class="page-description">Consulte comunicados, frequência e boletins disponíveis para sua conta.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('announcements.index') }}">Ver comunicados</a>
    </div>

    <div class="row g-3">
        @forelse ($students as $student)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="panel-card h-100">
                    <p class="eyebrow">{{ $student->schoolClass->name }} · {{ $student->schoolClass->year }}</p>
                    <h2 class="h4">{{ $student->name }}</h2>
                    <a class="btn btn-outline-primary" href="{{ route('students.report-card', $student) }}">Consultar boletim</a>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="empty-state"><h2>Nenhum estudante vinculado</h2><p>Peça à secretaria para revisar o cadastro e as permissões da sua conta.</p></div></div>
        @endforelse
    </div>
@endsection
