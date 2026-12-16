<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\AnnouncementAudience;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Announcement::class);

        $announcements = Announcement::query()
            ->with(['user', 'targetClass', 'targetSchool', 'targetStudent'])
            ->withExists([
                'reads as read_by_current_user' => fn ($query) => $query->where('user_id', $request->user()->id),
            ])
            ->tap(fn ($query) => AnnouncementAudience::apply($query, $request->user()))
            ->latest()
            ->paginate(10);
        $canViewEngagement = in_array($request->user()->role, ['direcao', 'coordenacao', 'gestao', 'administrador'], true);
        $announcements->getCollection()->each(function (Announcement $announcement) use ($canViewEngagement): void {
            if ($canViewEngagement) {
                $engagement = AnnouncementAudience::guardianEngagement($announcement);
                $announcement->setAttribute('guardian_read_count', $engagement['reads']);
                $announcement->setAttribute('guardian_audience_count', $engagement['recipients']);
                $announcement->setAttribute('guardian_read_percentage', $engagement['percentage']);
            }
        });

        return view('announcements.index', compact('announcements'));
    }

    public function engagement(Request $request, Announcement $announcement): JsonResponse
    {
        $this->authorize('viewEngagement', $announcement);

        return response()->json(AnnouncementAudience::guardianEngagement($announcement));
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Announcement::class);

        $user = request()->user();
        $isTeacher = $user->role === 'professor';
        if (! $isTeacher && ! $user->hasGlobalSchoolAccess() && ! $user->school_id) {
            return redirect()->route('dashboard')->withErrors([
                'school' => 'Sua conta ainda não está vinculada a uma escola. Solicite à Gestão o vínculo antes de publicar comunicados.',
            ]);
        }

        $classes = $isTeacher
            ? $user->classes()->orderBy('name')->get()
            : SchoolClass::query()
                ->when(! $user->hasGlobalSchoolAccess(), fn ($query) => $query->where('school_id', $user->school_id))
                ->orderBy('name')
                ->get();
        $schools = $isTeacher
            ? collect()
            : School::query()
                ->when(! $user->hasGlobalSchoolAccess(), fn ($query) => $query->whereKey($user->school_id))
                ->orderBy('name')
                ->get();
        $students = $isTeacher
            ? collect()
            : Student::query()
                ->with('schoolClass')
                ->when(! $user->hasGlobalSchoolAccess(), fn ($query) => $query->whereHas(
                    'schoolClass',
                    fn ($classQuery) => $classQuery->where('school_id', $user->school_id),
                ))
                ->orderBy('name')
                ->get();

        return view('announcements.create', compact('classes', 'isTeacher', 'schools', 'students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Announcement::class);
        $user = $request->user();
        $isTeacher = $user->role === 'professor';
        if (! $isTeacher && ! $user->hasGlobalSchoolAccess() && ! $user->school_id) {
            return redirect()->route('dashboard')->withErrors([
                'school' => 'Sua conta ainda não está vinculada a uma escola. Solicite à Gestão o vínculo antes de publicar comunicados.',
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:10000'],
            'target_class_id' => [$isTeacher ? 'required' : 'nullable', 'integer', 'exists:classes,id'],
            'target_school_id' => [$isTeacher ? 'prohibited' : 'nullable', 'integer', 'exists:schools,id'],
            'target_student_id' => [$isTeacher ? 'prohibited' : 'nullable', 'integer', 'exists:students,id'],
        ]);
        $targets = collect(['target_class_id', 'target_school_id', 'target_student_id'])
            ->filter(fn (string $key) => filled($validated[$key] ?? null));
        if ($targets->count() > 1) {
            return back()->withErrors(['audience' => 'Escolha apenas um público específico por comunicado.'])->withInput();
        }

        if ($isTeacher) {
            abort_unless($user->classes()->whereKey($validated['target_class_id'])->exists(), 403);
        } elseif (! $user->hasGlobalSchoolAccess()) {
            if (! empty($validated['target_school_id']) && (int) $validated['target_school_id'] !== $request->user()->school_id) {
                abort(403);
            }
            if (! empty($validated['target_class_id']) && ! SchoolClass::query()
                ->whereKey($validated['target_class_id'])
                ->where('school_id', $request->user()->school_id)
                ->exists()) {
                abort(403);
            }
            if (! empty($validated['target_student_id']) && ! Student::query()
                ->whereKey($validated['target_student_id'])
                ->whereHas('schoolClass', fn ($query) => $query->where('school_id', $request->user()->school_id))
                ->exists()) {
                abort(403);
            }
        }

        $user->announcements()->create($validated);

        return redirect()
            ->route('announcements.index')
            ->with('status', 'Comunicado publicado.');
    }

    public function confirmRead(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('confirmRead', $announcement);

        $announcement->reads()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['read_at' => now()],
        );

        return back()->with('status', 'Leitura confirmada.');
    }
}
