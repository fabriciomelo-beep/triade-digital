@extends('layouts.app')

@section('title', 'Conversa institucional — Tríade Digital')
@section('topbar-title', 'Conversa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Canal institucional</p>
            <h1>{{ $conversation->student->name }} · {{ $conversation->student->schoolClass->name }}</h1>
            <p class="page-description">Responsável: {{ $conversation->guardian->name }} · Equipe: {{ $conversation->staff->name }}</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('chat.index') }}">Voltar às conversas</a>
    </div>

    <section class="panel-card mb-4" aria-label="Histórico de mensagens">
        @forelse ($conversation->messages as $message)
            <article class="border-bottom py-3">
                <p class="mb-1"><strong>{{ $message->sender->name }}</strong> <time class="text-muted" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d/m/Y H:i') }}</time></p>
                <p class="mb-0" style="white-space: pre-wrap">{{ $message->body }}</p>
            </article>
        @empty
            <p class="mb-0 text-muted">Ainda não há mensagens. Escreva para iniciar a conversa.</p>
        @endforelse
    </section>

    @if (auth()->user()->role === 'responsavel')
        @php($todaySchedule = $conversation->staff->chatSchedules->firstWhere('weekday', now('America/Sao_Paulo')->dayOfWeekIso))
        <p class="text-muted">Atendimento hoje: {{ $todaySchedule && $todaySchedule->is_active ? substr($todaySchedule->starts_at, 0, 5).'–'.substr($todaySchedule->ends_at, 0, 5) : 'fechado' }} (horário de Brasília).</p>
    @endif

    <form method="POST" action="{{ route('chat.messages.store', $conversation) }}" class="panel-card">
        @csrf
        <label class="form-label" for="message-body">Nova mensagem</label>
        <textarea class="form-control mb-3" id="message-body" name="body" rows="4" maxlength="4000" required></textarea>
        <button class="btn btn-primary" type="submit">Enviar mensagem</button>
    </form>
@endsection
