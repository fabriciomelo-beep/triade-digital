@extends('layouts.app')

@section('title', 'Painel de alertas — Tríade Digital')
@section('topbar-title', 'Painel de evasão')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow eyebrow-danger"><i class="bi bi-activity" aria-hidden="true"></i> Busca ativa</p>
            <h1>Painel de evasão</h1>
            <p class="page-description">Acompanhe as chamadas recentes e registre cada contato de busca ativa.</p>
        </div>
        <span class="alert-counter"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i><strong>{{ $alerts->total() }}</strong><span>alertas em aberto</span></span>
    </div>

    <section class="alert-intro-card" aria-label="Sobre os alertas">
        <span class="alert-intro-icon"><i class="bi bi-heart-pulse" aria-hidden="true"></i></span>
        <div>
            <strong>Alerta na terceira data registrada com ausência</strong>
            <p>O alerta é aberto quando as três datas mais recentes com chamada registrada estão como ausente. Datas sem chamada não contam; corrigir uma frequência recalcula o alerta.</p>
        </div>
        <span class="alert-intro-tag">Prioridade</span>
    </section>

    @if ($alerts->isEmpty())
        <div class="empty-state empty-state-success">
            <span class="empty-state-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
            <h2>Nenhum alerta aberto</h2>
            <p>Não há alunos sinalizados para acompanhamento neste momento.</p>
        </div>
    @else
        <section class="panel-card alert-table-panel">
            <div class="panel-card-heading">
                <div>
                    <p class="eyebrow">Ação da coordenação</p>
                    <h2>Alunos para acompanhar</h2>
                </div>
                <span class="secure-chip"><i class="bi bi-lock" aria-hidden="true"></i> Acesso restrito</span>
            </div>
            <div class="table-responsive">
                <table class="table alert-table align-middle">
                    <caption class="visually-hidden">Alunos com faltas consecutivas, histórico de acompanhamento e ações disponíveis</caption>
                    <thead>
                        <tr><th scope="col">Aluno</th><th scope="col">Turma</th><th scope="col">Tempo de ausência</th><th scope="col">Ações</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($alerts as $alert)
                            @php($hasPortalGuardian = $alert->student->guardians->contains(fn ($guardian) => $guardian->is_active && $guardian->pivot->can_receive_messages))
                            <tr class="table-danger">
                                <th scope="row"><span class="badge text-bg-danger me-1">Alerta aberto</span>{{ $alert->student->name }}</th>
                                <td>{{ $alert->student->schoolClass->name }}</td>
                                <td>
                                    <strong>Ausente nas 3 últimas chamadas</strong><br>
                                    <small>
                                        @if ($alert->first_absence_on && $alert->last_absence_on)
                                            {{ $alert->first_absence_on->format('d/m/Y') }} a {{ $alert->last_absence_on->format('d/m/Y') }}
                                        @else
                                            Registrado em {{ $alert->created_at->format('d/m/Y') }}
                                        @endif
                                        <br>
                                        @if ($alert->days_since_first_absence !== null)
                                            {{ $alert->days_since_first_absence }} dias corridos desde a primeira falta registrada
                                        @else
                                            Duração indisponível
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if ($hasPortalGuardian)
                                            <form method="POST" action="{{ route('coordinator.alerts.notify', $alert) }}">
                                                @csrf
                                                <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-chat-dots" aria-hidden="true"></i> Notificar responsável</button>
                                            </form>
                                        @else
                                            <span class="badge text-bg-warning">Conta familiar não vinculada</span>
                                        @endif
                                        @if ($alert->student->chatConversations->isNotEmpty())
                                            <details>
                                                <summary>Histórico da família ({{ $alert->student->chatConversations->count() }} {{ $alert->student->chatConversations->count() === 1 ? 'conversa' : 'conversas' }})</summary>
                                                <ul class="small mt-2">
                                                    @foreach ($alert->student->chatConversations as $conversation)
                                                        <li>
                                                            <a href="{{ route('chat.conversations.show', $conversation) }}">
                                                                {{ $conversation->guardian->name }} · {{ $conversation->updated_at->format('d/m/Y H:i') }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('coordinator.alerts.report', $alert) }}">Relatório de busca ativa</a>
                                    </div>
                                    <details class="mt-2">
                                        <summary>Registrar contato ou encaminhamento</summary>
                                        <form method="POST" action="{{ route('coordinator.alerts.followups.store', $alert) }}" class="mt-2">
                                            @csrf
                                            <label class="form-label" for="followup-action-{{ $alert->id }}">Ação realizada</label>
                                            <select class="form-select form-select-sm mb-2" id="followup-action-{{ $alert->id }}" name="action" required>
                                                <option value="telefonema">Chamada telefônica</option>
                                                <option value="reuniao">Reunião</option>
                                                <option value="visita">Visita de busca ativa</option>
                                                <option value="assistencia_social">Encaminhamento à assistência social</option>
                                                <option value="conselho_tutelar">Encaminhamento ao Conselho Tutelar</option>
                                                <option value="outro">Outra ação</option>
                                                <option value="resolvido">Encerrar alerta</option>
                                            </select>
                                            <label class="form-label" for="followup-notes-{{ $alert->id }}">Registro</label>
                                            <textarea class="form-control form-control-sm mb-2" id="followup-notes-{{ $alert->id }}" name="notes" rows="2" maxlength="3000" required></textarea>
                                            <p class="form-text">Encaminhamentos externos ficam registrados no histórico; o portal não os envia automaticamente.</p>
                                            <button class="btn btn-outline-primary btn-sm" type="submit">Salvar acompanhamento</button>
                                        </form>
                                    </details>
                                    @if ($alert->followups->isNotEmpty())
                                        <details class="mt-2">
                                            <summary>Histórico ({{ $alert->followups->count() }})</summary>
                                            <ul class="small mt-2">
                                                @foreach ($alert->followups as $followup)
                                                    <li>{{ $followup->contacted_at?->format('d/m/Y H:i') }} · {{ str_replace('_', ' ', ucfirst($followup->action)) }} — {{ $followup->notes }}</li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="panel-card-footer">{{ $alerts->links() }}</div>
        </section>
    @endif
@endsection
