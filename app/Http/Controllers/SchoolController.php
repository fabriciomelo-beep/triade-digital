<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $schools = School::query()
            ->when(
                ! $request->user()->hasGlobalSchoolAccess(),
                fn ($query) => $query->whereKey($request->user()->school_id),
            )
            ->withCount(['classes', 'users'])
            ->orderBy('name')
            ->get();
        $classes = SchoolClass::query()
            ->with('school')
            ->withCount('students')
            ->when(
                ! $request->user()->hasGlobalSchoolAccess(),
                fn ($query) => $query
                    ->whereNotNull('school_id')
                    ->where('school_id', $request->user()->school_id),
            )
            ->orderBy('name')
            ->get();
        $teachers = User::query()
            ->where('role', 'professor')
            ->when(
                ! $request->user()->hasGlobalSchoolAccess(),
                function ($query) use ($request): void {
                    if (! $request->user()->school_id) {
                        $query->whereRaw('1 = 0');
                    } else {
                        $query->where(
                            fn ($teachers) => $teachers
                                ->where('school_id', $request->user()->school_id)
                                ->orWhereNull('school_id'),
                        );
                    }
                },
            )
            ->orderBy('name')
            ->get();
        $staffUsers = User::query()
            ->whereIn('role', ['professor', 'coordenacao', 'direcao', 'secretaria', 'gestao'])
            ->when(
                ! $request->user()->hasGlobalSchoolAccess(),
                fn ($query) => $query
                    ->whereNotNull('school_id')
                    ->where('school_id', $request->user()->school_id),
            )
            ->orderBy('name')
            ->get();
        $unassignedClasses = $request->user()->hasGlobalSchoolAccess()
            ? SchoolClass::query()->whereNull('school_id')->orderBy('name')->get()
            : collect();

        return view('schools.index', compact('classes', 'schools', 'staffUsers', 'teachers', 'unassignedClasses'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasGlobalSchoolAccess(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'municipality' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $school = School::create($validated);

        if ($request->user()->role === 'gestao' && ! $request->user()->school_id) {
            $request->user()->update(['school_id' => $school->id]);
        }

        return back()->with('status', 'Escola cadastrada.');
    }

    public function destroySchool(Request $request, School $school): RedirectResponse
    {
        abort_unless($request->user()->hasGlobalSchoolAccess(), 403);

        [$classCount, $studentCount] = DB::transaction(function () use ($school): array {
            $school = School::query()->lockForUpdate()->findOrFail($school->getKey());
            $classIds = SchoolClass::query()
                ->where('school_id', $school->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->all();

            Announcement::query()->where('target_school_id', $school->id)->delete();
            $studentCount = $this->deleteClassesAndStudents($classIds);
            $school->delete();

            return [count($classIds), $studentCount];
        });

        return back()->with(
            'status',
            "Exclusão permanente concluída: {$classCount} turma(s), {$studentCount} aluno(s) e dados vinculados removidos. As contas institucionais foram mantidas sem vínculo com a escola.",
        );
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'shift' => ['required', Rule::in(['manha', 'tarde', 'noite', 'integral'])],
            'school_id' => ['required', 'integer', 'exists:schools,id'],
            'teacher_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if (! $request->user()->hasGlobalSchoolAccess()
            && (! $request->user()->school_id || $request->user()->school_id !== (int) $validated['school_id'])) {
            abort(403);
        }

        $teacher = User::query()->findOrFail($validated['teacher_id']);
        abort_unless($teacher->role === 'professor', 422, 'A conta selecionada não é de professor.');
        if ($teacher->school_id && $teacher->school_id !== (int) $validated['school_id']) {
            abort(403);
        }
        if ($teacher->classes()->whereNotNull('school_id')->where('school_id', '!=', $validated['school_id'])->exists()) {
            abort(403);
        }

        $schoolClass = SchoolClass::create(collect($validated)->except('teacher_id')->all());
        $schoolClass->teachers()->sync([$teacher->id]);
        if (! $teacher->school_id) {
            $teacher->update(['school_id' => $schoolClass->school_id]);
        }

        return back()->with('status', 'Turma cadastrada.');
    }

    public function destroyClass(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        abort_unless($request->user()->hasGlobalSchoolAccess(), 403);

        $studentCount = DB::transaction(function () use ($schoolClass): int {
            $schoolClass = SchoolClass::query()->lockForUpdate()->findOrFail($schoolClass->getKey());

            return $this->deleteClassesAndStudents([$schoolClass->id]);
        });

        return back()->with(
            'status',
            "Exclusão permanente concluída: a turma, {$studentCount} aluno(s) e os dados vinculados foram removidos.",
        );
    }

    public function assignExistingClass(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasGlobalSchoolAccess(), 403);

        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'school_id' => ['required', 'integer', 'exists:schools,id'],
        ]);
        $schoolClass = SchoolClass::query()->with('teachers')->findOrFail($validated['class_id']);
        abort_unless(
            $schoolClass->school_id === null || $schoolClass->school_id === (int) $validated['school_id'],
            403,
        );
        foreach ($schoolClass->teachers as $teacher) {
            if (
                ($teacher->school_id && $teacher->school_id !== (int) $validated['school_id'])
                || $teacher->classes()
                    ->whereNotNull('school_id')
                    ->where('school_id', '!=', $validated['school_id'])
                    ->exists()
            ) {
                abort(403, 'A turma possui um professor vinculado a outra escola.');
            }
        }

        DB::transaction(function () use ($schoolClass, $validated): void {
            $schoolClass->update(['school_id' => $validated['school_id']]);
            foreach ($schoolClass->teachers as $teacher) {
                if (! $teacher->school_id) {
                    $teacher->update(['school_id' => $validated['school_id']]);
                }
            }
        });

        return back()->with('status', 'Turma existente e equipe vinculadas à escola.');
    }

    public function assignUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'school_id' => ['required', 'integer', 'exists:schools,id'],
        ]);
        if (! $request->user()->hasGlobalSchoolAccess()
            && (! $request->user()->school_id || $request->user()->school_id !== (int) $validated['school_id'])) {
            abort(403);
        }

        $staff = User::query()
            ->whereKey($validated['user_id'])
            ->whereIn('role', ['professor', 'coordenacao', 'direcao', 'secretaria', 'gestao'])
            ->firstOrFail();
        if (
            ! $request->user()->hasGlobalSchoolAccess()
            && $staff->school_id
            && $staff->school_id !== (int) $validated['school_id']
        ) {
            abort(403);
        }
        if ($staff->classes()->whereNotNull('school_id')->where('school_id', '!=', $validated['school_id'])->exists()) {
            abort(403);
        }
        $staff->update(['school_id' => $validated['school_id']]);

        return back()->with('status', 'Perfil institucional vinculado à escola.');
    }

    private function deleteClassesAndStudents(array $classIds): int
    {
        if ($classIds === []) {
            return 0;
        }

        $classIds = SchoolClass::query()
            ->whereKey($classIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->pluck('id')
            ->all();

        if ($classIds === []) {
            return 0;
        }

        Announcement::query()->whereIn('target_class_id', $classIds)->delete();

        $students = Student::query()
            ->whereIn('class_id', $classIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id', 'user_id']);
        $studentIds = $students->modelKeys();
        $guardianIds = collect();

        if ($studentIds !== []) {
            $guardianIds = DB::table('student_guardians')
                ->whereIn('student_id', $studentIds)
                ->distinct()
                ->pluck('user_id');

            Announcement::query()->whereIn('target_student_id', $studentIds)->delete();
            Attendance::query()->whereIn('student_id', $studentIds)->delete();
            Alert::query()->whereIn('student_id', $studentIds)->delete();

            $studentUserIds = $students->pluck('user_id')->filter()->unique();
            $studentAccounts = User::query()
                ->whereIn('id', $studentUserIds)
                ->where('role', 'aluno')
                ->get();
            foreach ($studentAccounts as $studentAccount) {
                $this->deleteUserAccount($studentAccount);
            }

            Student::query()->whereKey($studentIds)->delete();

            $orphanedGuardians = User::query()
                ->whereIn('id', $guardianIds)
                ->where('role', 'responsavel')
                ->get();
            foreach ($orphanedGuardians as $guardian) {
                if (
                    ! $guardian->guardedStudents()->exists()
                    && ! DB::table('chat_conversations')->where('guardian_id', $guardian->id)->exists()
                ) {
                    $this->deleteUserAccount($guardian);
                }
            }
        }

        SchoolClass::query()->whereKey($classIds)->delete();

        return count($studentIds);
    }

    private function deleteUserAccount(User $user): void
    {
        $user->tokens()->delete();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        if ($user->email) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        }

        Announcement::query()->where('user_id', $user->id)->delete();
        Attendance::query()->where('user_id', $user->id)->delete();
        $user->delete();
    }
}
