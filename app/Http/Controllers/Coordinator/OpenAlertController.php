<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\AlertFollowup;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OpenAlertController extends Controller
{
    public function index(Request $request): View
    {
        $alerts = Alert::query()
            ->with([
                'student.schoolClass',
                'student.guardians',
                'student.chatConversations.guardian',
                'followups.user',
            ])
            ->where('is_resolved', false)
            ->when(! $request->user()->hasGlobalSchoolAccess(), fn ($query) => $query->whereHas(
                'student.schoolClass',
                fn ($classQuery) => $classQuery
                    ->whereNotNull('school_id')
                    ->where('school_id', $request->user()->school_id),
            ))
            ->latest()
            ->paginate(20);

        return view('coordinator.alerts.index', compact('alerts'));
    }

    public function notifyGuardian(Request $request, Alert $alert): RedirectResponse
    {
        $this->ensureAlertInScope($request, $alert);
        $alert->loadMissing(['student.schoolClass', 'student.guardians']);
        $student = $alert->student;
        $guardian = $student->guardians
            ->first(fn ($account) => $account->is_active && $account->pivot->can_receive_messages);

        if (! $guardian) {
            throw ValidationException::withMessages([
                'guardian' => 'Não há uma conta ativa de responsável autorizada para mensagens. Registre o contato por telefone ou atualize o vínculo familiar.',
            ]);
        }

        $conversation = ChatConversation::query()->firstOrCreate([
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'staff_id' => $request->user()->id,
        ]);
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'body' => "A escola precisa conversar com a família sobre a frequência de {$student->name}. A equipe está disponível para combinar os próximos passos de busca ativa.",
        ]);
        $conversation->touch();
        AlertFollowup::create([
            'alert_id' => $alert->id,
            'user_id' => $request->user()->id,
            'action' => 'notificacao_no_portal',
            'notes' => 'Notificação enviada pelo canal institucional.',
            'contacted_at' => now(),
        ]);

        return redirect()->route('chat.conversations.show', $conversation)
            ->with('status', 'Notificação registrada no canal institucional.');
    }

    public function storeFollowup(Request $request, Alert $alert): RedirectResponse
    {
        $this->ensureAlertInScope($request, $alert);
        $validated = $request->validate([
            'action' => ['required', Rule::in(['telefonema', 'reuniao', 'visita', 'assistencia_social', 'conselho_tutelar', 'outro', 'resolvido'])],
            'notes' => ['required', 'string', 'max:3000'],
        ]);
        AlertFollowup::create([
            'alert_id' => $alert->id,
            'user_id' => $request->user()->id,
            'action' => $validated['action'],
            'notes' => $validated['notes'],
            'contacted_at' => now(),
        ]);
        if ($validated['action'] === 'resolvido') {
            $alert->update(['is_resolved' => true, 'resolved_at' => now()]);
        }

        return back()->with('status', 'Acompanhamento de busca ativa registrado.');
    }

    public function report(Request $request, Alert $alert): View
    {
        $this->ensureAlertInScope($request, $alert);
        $alert->load(['student.schoolClass.school', 'student.guardians', 'followups.user']);
        $recentAbsences = $alert->student->attendances()
            ->where('status', 'ausente')
            ->orderByDesc('date')
            ->limit(3)
            ->get();

        return view('coordinator.alerts.report', compact('alert', 'recentAbsences'));
    }

    private function ensureAlertInScope(Request $request, Alert $alert): void
    {
        if ($request->user()->hasGlobalSchoolAccess()) {
            return;
        }

        if (! $request->user()->school_id || ! $alert->student()
            ->whereHas('schoolClass', fn ($query) => $query->where('school_id', $request->user()->school_id))
            ->exists()) {
            abort(404);
        }
    }
}
