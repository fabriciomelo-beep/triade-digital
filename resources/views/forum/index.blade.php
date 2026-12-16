@extends('layouts.app')

@section('title', 'Fórum de estudos — Tríade Digital')
@section('topbar-title', 'Fórum de estudos')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-chat-square-text" aria-hidden="true"></i> Comunidade de aprendizagem</p>
            <h1>Fórum de estudos</h1>
            <p class="page-description">Compartilhe dúvidas e estratégias de estudo. Não publique dados pessoais seus ou de outras pessoas.</p>
        </div>
        <span class="secure-chip"><i class="bi bi-book" aria-hidden="true"></i> Orientação de estudos</span>
    </div>

    <section class="panel-card mb-4">
        <h2 class="h4">Criar tópico</h2>
        <form method="POST" action="{{ route('forum.store') }}" class="row g-3">
            @csrf
            <div class="col-12 col-md-4">
                <label class="form-label" for="topic-subject">Assunto</label>
                <select class="form-select" id="topic-subject" name="subject" required>
                    <option value="organizacao">Organização</option>
                    <option value="ciencias">Ciências</option>
                    <option value="matematica">Matemática</option>
                    <option value="linguagens">Linguagens</option>
                    <option value="estudo-em-grupo">Estudo em grupo</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label" for="topic-title">Título</label>
                <input class="form-control" id="topic-title" name="title" maxlength="180" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="topic-body">Dúvida ou contribuição</label>
                <textarea class="form-control" id="topic-body" name="body" rows="3" maxlength="5000" required></textarea>
            </div>
            <div class="col-12"><button class="btn btn-primary" type="submit">Publicar tópico</button></div>
        </form>
    </section>

    <section aria-label="Tópicos de estudo">
        @forelse ($topics as $topic)
            <article class="panel-card mb-4">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <p class="eyebrow mb-1">{{ str($topic->subject)->replace('-', ' ')->title() }} · {{ $topic->user->name }}</p>
                        <h2 class="h4">{{ $topic->title }}</h2>
                    </div>
                    <div class="d-flex flex-wrap align-items-start gap-2">
                        @if (in_array(auth()->user()->role, ['professor', 'coordenacao', 'direcao', 'gestao', 'administrador'], true))
                            <form method="POST" action="{{ route('forum.lock', $topic) }}">
                                @csrf
                                <button class="btn btn-sm {{ $topic->is_locked ? 'btn-outline-success' : 'btn-outline-secondary' }}" type="submit">
                                    {{ $topic->is_locked ? 'Reabrir tópico' : 'Bloquear tópico' }}
                                </button>
                            </form>
                        @elseif ($topic->is_locked)
                            <span class="badge text-bg-secondary">Discussão encerrada</span>
                        @endif
                        @if ($topic->user_id === auth()->id() || in_array(auth()->user()->role, ['professor', 'coordenacao', 'direcao', 'gestao', 'administrador'], true))
                            <form method="POST" action="{{ route('forum.destroy', $topic) }}" onsubmit="return confirm('Excluir permanentemente este tópico e todas as respostas?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Excluir tópico</button>
                            </form>
                        @endif
                    </div>
                </div>
                <p style="white-space: pre-wrap">{{ $topic->body }}</p>
                <h3 class="h6">Respostas ({{ $topic->replies_count }})</h3>
                @forelse ($topic->replies as $reply)
                    <div class="border-start border-3 ps-3 mb-3">
                        <p class="small text-muted mb-1">{{ $reply->user->name }} · {{ $reply->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-0" style="white-space: pre-wrap">{{ $reply->body }}</p>
                    </div>
                @empty
                    <p class="text-muted">Ainda não há respostas.</p>
                @endforelse
                @unless ($topic->is_locked && auth()->user()->role === 'aluno')
                    <form method="POST" action="{{ route('forum.reply', $topic) }}" class="mt-3">
                        @csrf
                        <label class="form-label" for="reply-{{ $topic->id }}">Responder</label>
                        <textarea class="form-control mb-2" id="reply-{{ $topic->id }}" name="body" rows="2" maxlength="3000" required></textarea>
                        <button class="btn btn-outline-primary btn-sm" type="submit">Enviar resposta</button>
                    </form>
                @endunless
            </article>
        @empty
            <div class="empty-state">
                <h2>Seja a primeira pessoa a publicar</h2>
                <p>Crie um tópico para começar a troca de conhecimento.</p>
            </div>
        @endforelse
        {{ $topics->links() }}
    </section>

    <aside class="panel-card mt-4">
        <h2 class="h5">Combinados da comunidade</h2>
        <ul class="mb-0">
            <li>Respeite as pessoas e as diferentes opiniões.</li>
            <li>Não compartilhe dados pessoais, imagens ou informações de menores.</li>
            <li>Peça apoio a um professor quando necessário.</li>
        </ul>
    </aside>
@endsection
