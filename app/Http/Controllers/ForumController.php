<?php

namespace App\Http\Controllers;

use App\Models\ForumReply;
use App\Models\ForumTopic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ForumController extends Controller
{
    private const MODERATOR_ROLES = ['professor', 'coordenacao', 'direcao', 'gestao', 'administrador'];

    public function index(Request $request): View
    {
        $topics = ForumTopic::query()
            ->with(['user', 'replies.user'])
            ->withCount('replies')
            ->latest()
            ->paginate(15);

        return view('forum.index', compact('topics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', Rule::in(['organizacao', 'ciencias', 'matematica', 'linguagens', 'estudo-em-grupo', 'outro'])],
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
        ]);
        ForumTopic::create($validated + ['user_id' => $request->user()->id]);

        return back()->with('status', 'Tópico publicado.');
    }

    public function reply(Request $request, ForumTopic $topic): RedirectResponse
    {
        abort_if($topic->is_locked && ! in_array($request->user()->role, ['professor', 'coordenacao', 'direcao', 'gestao', 'administrador'], true), 403);
        $validated = $request->validate(['body' => ['required', 'string', 'max:3000']]);
        ForumReply::create($validated + ['forum_topic_id' => $topic->id, 'user_id' => $request->user()->id]);

        return back()->with('status', 'Resposta publicada.');
    }

    public function toggleLock(Request $request, ForumTopic $topic): RedirectResponse
    {
        $topic->update(['is_locked' => ! $topic->is_locked]);

        return back()->with('status', $topic->is_locked ? 'Tópico bloqueado.' : 'Tópico reaberto.');
    }

    public function destroy(Request $request, ForumTopic $topic): RedirectResponse
    {
        abort_unless(
            $topic->user_id === $request->user()->id
                || in_array($request->user()->role, self::MODERATOR_ROLES, true),
            403,
        );

        $topic->delete();

        return back()->with('status', 'Tópico e respostas excluídos.');
    }
}
