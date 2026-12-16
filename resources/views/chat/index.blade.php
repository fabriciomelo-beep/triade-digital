@extends('layouts.app')

@section('title', 'Comunicação com famílias — Tríade Digital')
@section('topbar-title', 'Comunicação')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-chat-dots" aria-hidden="true"></i> Canal institucional</p>
            <h1>Comunicação com famílias</h1>
            <p class="page-description">Mensagens registradas no portal, sem uso de números pessoais de professores.</p>
        </div>
    </div>

    @if (auth()->user()->role !== 'responsavel')
        <section class="panel-card mb-4">
            <h2 class="h4">Meu horário de atendimento</h2>
            <p class="text-muted">As mensagens de responsáveis só poderão ser enviadas nos horários ativos. Fuso horário: Brasília.</p>
            <form method="POST" action="{{ route('chat.schedules.store') }}" class="row g-3">
                @csrf
                @php($weekdays = [1 => 'Segunda', 2 => 'Terça', 3 => 'Quarta', 4 => 'Quinta', 5 => 'Sexta', 6 => 'Sábado', 7 => 'Domingo'])
                @foreach ($weekdays as $day => $label)
                    @php($schedule = $schedules->get($day))
                    <fieldset class="col-12 col-md-6 col-xl-4">
                        <legend class="h6">{{ $label }}</legend>
                        <div class="row g-2 align-items-end">
                            <div class="col-5">
                                <label class="form-label" for="schedule-start-{{ $day }}">Das</label>
                                <input class="form-control" id="schedule-start-{{ $day }}" type="time" name="schedules[{{ $day }}][starts_at]" value="{{ $schedule ? substr($schedule->starts_at, 0, 5) : '' }}">
                            </div>
                            <div class="col-5">
                                <label class="form-label" for="schedule-end-{{ $day }}">Até</label>
                                <input class="form-control" id="schedule-end-{{ $day }}" type="time" name="schedules[{{ $day }}][ends_at]" value="{{ $schedule ? substr($schedule->ends_at, 0, 5) : '' }}">
                            </div>
                            <div class="col-2">
                                <label class="form-check-label" for="schedule-active-{{ $day }}">Ativar</label>
                                <input class="form-check-input" id="schedule-active-{{ $day }}" type="checkbox" name="schedules[{{ $day }}][is_active]" value="1" aria-label="Ativar {{ $label }}" @checked($schedule?->is_active)>
                            </div>
                        </div>
                    </fieldset>
                @endforeach
                <div class="col-12"><button class="btn btn-primary" type="submit">Salvar horários</button></div>
            </form>
        </section>
    @endif

    <section class="panel-card mb-4">
        <h2 class="h4">{{ auth()->user()->role === 'responsavel' ? 'Iniciar conversa com a escola' : 'Iniciar conversa' }}</h2>
        <form method="POST" action="{{ route('chat.conversations.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-4">
                <label class="form-label" for="chat-student">Aluno</label>
                <select class="form-select" id="chat-student" name="student_id" required>
                    <option value="">Selecione</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" data-class-id="{{ $student->class_id }}">{{ $student->name }} — {{ $student->schoolClass->name }}</option>
                    @endforeach
                </select>
            </div>
            @if (auth()->user()->role === 'responsavel')
                <div class="col-12 col-md-5">
                    <label class="form-label" for="chat-staff">Professor ou equipe</label>
                    <select class="form-select" id="chat-staff" name="staff_id" required>
                        <option value="">Selecione</option>
                        @foreach ($staff as $member)
                            <option value="{{ $member->id }}" data-class-ids="{{ $member->classes->modelKeys() ? implode(',', $member->classes->modelKeys()) : '' }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="col-12 col-md-4">
                    <label class="form-label" for="chat-guardian">Responsável</label>
                    <select class="form-select" id="chat-guardian" name="guardian_id" required>
                        <option value="">Selecione</option>
                        @foreach ($students as $student)
                            @foreach ($student->guardians as $guardian)
                                <option value="{{ $guardian->id }}" data-student-id="{{ $student->id }}">{{ $student->name }} — {{ $guardian->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    <input type="hidden" name="staff_id" value="{{ auth()->id() }}">
                </div>
            @endif
            <div class="col-12 col-md-3"><button class="btn btn-primary w-100" type="submit">Abrir conversa</button></div>
        </form>
    </section>

    <script>
        const chatStudent = document.getElementById('chat-student');
        const chatOther = document.getElementById('{{ auth()->user()->role === 'responsavel' ? 'chat-staff' : 'chat-guardian' }}');
        if (chatStudent && chatOther) {
            const filterChatContacts = () => {
                const selected = chatStudent.selectedOptions[0];
                const classId = selected?.dataset.classId;
                const studentId = selected?.value;
                Array.from(chatOther.options).forEach((option, index) => {
                    if (index === 0) return;
                    const belongs = option.dataset.classIds
                        ? option.dataset.classIds.split(',').includes(classId)
                        : option.dataset.classId
                            ? option.dataset.classId === classId
                            : option.dataset.studentId === studentId;
                    option.hidden = !belongs;
                    option.disabled = !belongs;
                });
                chatOther.value = '';
            };
            chatStudent.addEventListener('change', filterChatContacts);
            filterChatContacts();
        }
    </script>

    <section class="panel-card">
        <h2 class="h4">Conversas</h2>
        @forelse ($conversations as $conversation)
            <a class="d-flex flex-wrap justify-content-between gap-2 border-bottom px-3 py-3 text-decoration-none" href="{{ route('chat.conversations.show', $conversation) }}">
                <span><strong>{{ $conversation->student->name }}</strong><br><span class="text-muted">{{ $conversation->guardian->name }} · {{ $conversation->staff->name }}</span></span>
                <span class="text-muted">{{ $conversation->updated_at->format('d/m/Y H:i') }}</span>
            </a>
        @empty
            <p class="mb-0 px-3 pb-3 text-muted">Nenhuma conversa disponível.</p>
        @endforelse
    </section>
@endsection
