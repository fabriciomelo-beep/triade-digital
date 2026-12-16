<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\ChatSchedule;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $conversations = $this->visibleConversations($user)
            ->with(['student', 'guardian', 'staff'])
            ->withMax('messages', 'created_at')
            ->latest('updated_at')
            ->get();
        $students = $user->role === 'responsavel'
            ? $user->guardedStudents()->wherePivot('can_receive_messages', true)->with('schoolClass')->get()
            : Student::query()
                ->with(['schoolClass', 'guardians'])
                ->where('status', 'ativo')
                ->when($user->role === 'professor', fn ($query) => $query->whereIn(
                    'class_id',
                    $user->classes()->select('classes.id'),
                ))
                ->when($user->role !== 'professor' && ! $user->hasGlobalSchoolAccess(), fn ($query) => $query->whereHas(
                    'schoolClass',
                    fn ($classQuery) => $classQuery
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id),
                ))
                ->orderBy('name')
                ->get();
        $staff = User::query()
            ->where('role', 'professor')
            ->when($user->role !== 'responsavel' && ! $user->hasGlobalSchoolAccess(), function ($query) use ($user): void {
                if (! $user->school_id) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->where('school_id', $user->school_id);
                }
            })
            ->when($user->role === 'responsavel', function ($query) use ($user): void {
                $classIds = $user->guardedStudents()
                    ->wherePivot('can_receive_messages', true)
                    ->select('students.class_id');
                $query->where(function ($staff) use ($classIds): void {
                    $staff->where(function ($teachers) use ($classIds): void {
                        $teachers->where('role', 'professor')
                            ->whereHas('classes', fn ($classes) => $classes->whereIn('classes.id', $classIds));
                    });
                });
            })
            ->with('classes:id')
            ->orderBy('name')
            ->get();
        $schedules = $user->chatSchedules()->orderBy('weekday')->get()->keyBy('weekday');

        return view('chat.index', compact('conversations', 'schedules', 'staff', 'students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'guardian_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);
        $user = $request->user();
        $student = Student::query()->with('schoolClass')->findOrFail($validated['student_id']);
        $staff = User::query()->findOrFail($validated['staff_id']);

        if ($user->role === 'responsavel') {
            abort_unless(
                $user->guardedStudents()
                    ->where('students.id', $student->id)
                    ->wherePivot('can_receive_messages', true)
                    ->exists(),
                403,
            );
            abort_unless($this->isStaffForStudent($staff, $student), 403);
            $guardian = $user;
        } else {
            abort_unless($this->isStaffForStudent($user, $student), 403);
            abort_unless($staff->id === $user->id, 403);
            $guardian = $student->guardians()
                ->where('users.id', $validated['guardian_id'] ?? 0)
                ->wherePivot('can_receive_messages', true)
                ->firstOrFail();
            if ($staff->role === 'professor') {
                abort_unless($staff->classes()->whereKey($student->class_id)->exists(), 403);
            } elseif ($staff->school_id && $staff->school_id !== $student->schoolClass?->school_id) {
                abort(403);
            }
        }

        $conversation = ChatConversation::query()->firstOrCreate([
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'staff_id' => $staff->id,
        ]);

        return redirect()->route('chat.conversations.show', $conversation);
    }

    public function show(Request $request, ChatConversation $conversation): View
    {
        $this->authorizeConversation($request, $conversation);
        $conversation->load(['student.schoolClass', 'guardian', 'staff', 'messages.sender']);
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', compact('conversation'));
    }

    public function send(Request $request, ChatConversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        $validated = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        if ($request->user()->role === 'responsavel' && ! $this->isWithinChatHours($conversation->staff)) {
            throw ValidationException::withMessages([
                'body' => 'O horário de atendimento está fechado. Envie a mensagem durante o período informado no perfil da escola.',
            ]);
        }

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);
        $conversation->touch();

        return redirect()->route('chat.conversations.show', $conversation);
    }

    public function saveSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedules' => ['nullable', 'array'],
            'schedules.*.starts_at' => ['nullable', 'date_format:H:i'],
            'schedules.*.ends_at' => ['nullable', 'date_format:H:i'],
            'schedules.*.is_active' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['schedules'] ?? [] as $weekday => $schedule) {
            if (empty($schedule['starts_at']) && empty($schedule['ends_at'])) {
                $request->user()->chatSchedules()->where('weekday', $weekday)->delete();

                continue;
            }
            if (empty($schedule['starts_at']) || empty($schedule['ends_at']) || $schedule['starts_at'] >= $schedule['ends_at']) {
                throw ValidationException::withMessages([
                    "schedules.$weekday.ends_at" => 'Informe um intervalo de atendimento válido.',
                ]);
            }
            ChatSchedule::updateOrCreate(
                ['user_id' => $request->user()->id, 'weekday' => $weekday],
                [
                    'starts_at' => $schedule['starts_at'],
                    'ends_at' => $schedule['ends_at'],
                    'is_active' => (bool) ($schedule['is_active'] ?? false),
                ],
            );
        }

        return back()->with('status', 'Horários de atendimento atualizados.');
    }

    private function visibleConversations(User $user)
    {
        return ChatConversation::query()
            ->when($user->role === 'responsavel', function ($query) use ($user): void {
                $studentIds = $user->guardedStudents()
                    ->wherePivot('can_receive_messages', true)
                    ->select('students.id');
                $query->where('guardian_id', $user->id)->whereIn('student_id', $studentIds);
            })
            ->when($user->role === 'professor', fn ($query) => $query->where('staff_id', $user->id))
            ->when(
                ! in_array($user->role, ['responsavel', 'professor'], true) && ! $user->hasGlobalSchoolAccess(),
                fn ($query) => $query->whereHas(
                    'student.schoolClass',
                    fn ($classQuery) => $classQuery
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id),
                ),
            );
    }

    private function authorizeConversation(Request $request, ChatConversation $conversation): void
    {
        $user = $request->user();
        if ($user->role === 'responsavel') {
            abort_unless(
                $conversation->guardian_id === $user->id
                && $user->guardedStudents()
                    ->where('students.id', $conversation->student_id)
                    ->wherePivot('can_receive_messages', true)
                    ->exists(),
                404,
            );
        } elseif ($user->role === 'professor') {
            abort_unless(
                $conversation->staff_id === $user->id
                && $conversation->student()
                    ->whereIn('class_id', $user->classes()->select('classes.id'))
                    ->exists(),
                404,
            );
        } elseif (! $user->hasGlobalSchoolAccess()) {
            abort_unless($user->school_id, 404);
            abort_unless($conversation->student()->whereHas(
                'schoolClass',
                fn ($query) => $query->where('school_id', $user->school_id),
            )->exists(), 404);
        }
    }

    private function isStaffForStudent(User $staff, Student $student): bool
    {
        if ($staff->role === 'professor') {
            return $staff->classes()->whereKey($student->class_id)->exists();
        }

        if ($staff->hasGlobalSchoolAccess()) {
            return true;
        }

        return in_array($staff->role, ['coordenacao', 'direcao', 'secretaria'], true)
            && $staff->school_id !== null
            && $staff->school_id === $student->schoolClass?->school_id;
    }

    private function isWithinChatHours(User $staff): bool
    {
        $now = Carbon::now('America/Sao_Paulo');
        $schedule = $staff->chatSchedules()
            ->where('weekday', $now->dayOfWeekIso)
            ->where('is_active', true)
            ->first();

        return $schedule !== null
            && $now->format('H:i:s') >= $schedule->starts_at
            && $now->format('H:i:s') < $schedule->ends_at;
    }
}
