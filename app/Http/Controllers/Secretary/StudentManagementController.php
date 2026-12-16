<?php

namespace App\Http\Controllers\Secretary;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'class_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $user = $request->user();
        $search = trim($validated['search'] ?? '');
        $students = Student::query()
            ->with(['schoolClass.school', 'guardians', 'user'])
            ->when(! $user->hasGlobalSchoolAccess(), fn ($query) => $query->whereHas(
                'schoolClass',
                fn ($classQuery) => $classQuery
                    ->whereNotNull('school_id')
                    ->where('school_id', $user->school_id),
            ))
            ->when($validated['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->when($search !== '', fn ($query) => $query->where(function ($studentQuery) use ($search): void {
                $term = "%{$search}%";
                $studentQuery
                    ->where('students.name', 'like', $term)
                    ->orWhere('guardian_name', 'like', $term)
                    ->orWhere('guardian_phone', 'like', $term)
                    ->orWhere('guardian_email', 'like', $term)
                    ->orWhereHas('guardians', fn ($guardianQuery) => $guardianQuery
                        ->where('users.name', 'like', $term)
                        ->orWhere('users.email', 'like', $term));
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
        $classes = $this->classesFor($request);

        return view('secretary.students.index', compact('classes', 'students'));
    }

    public function create(Request $request): View
    {
        $classes = $this->classesFor($request);

        return view('secretary.students.form', ['classes' => $classes, 'student' => new Student]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStudent($request);
        $this->ensureClassIsInScope($request, (int) $validated['class_id']);

        DB::transaction(function () use ($request, $validated): void {
            $student = Student::create($this->studentAttributes($validated));
            $this->syncFamilyAccounts($student, $validated, $request->user());
        });

        return redirect()->route('secretary.students.index')->with('status', 'Aluno e vínculos familiares salvos.');
    }

    public function edit(Request $request, Student $student): View
    {
        $this->ensureStudentIsInScope($request, $student);
        $student->load(['guardians', 'user']);
        $classes = $this->classesFor($request);

        return view('secretary.students.form', compact('classes', 'student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $this->ensureStudentIsInScope($request, $student);
        $validated = $this->validateStudent($request, $student);
        $this->ensureClassIsInScope($request, (int) $validated['class_id']);

        DB::transaction(function () use ($request, $student, $validated): void {
            $student->update($this->studentAttributes($validated));
            $this->syncFamilyAccounts($student, $validated, $request->user());
        });

        return redirect()->route('secretary.students.index')->with('status', 'Cadastro e permissões familiares atualizados.');
    }

    public function destroy(Request $request, Student $student): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($request, $student): bool {
            $student = Student::query()->lockForUpdate()->findOrFail($student->getKey());
            $this->ensureStudentIsInScope($request, $student);

            if ($student->hasDeletionDependencies()) {
                return false;
            }

            $student->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('secretary.students.index')->with(
                'error',
                'Este aluno possui dados ou acessos vinculados e não pode ser excluído. Inative o cadastro para preservar o histórico.',
            );
        }

        return redirect()->route('secretary.students.index')->with('status', 'Cadastro do aluno excluído permanentemente.');
    }

    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_phone' => ['required', 'string', 'max:50'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'guardian_relationship' => ['required', 'string', 'max:80'],
            'guardian_can_view_records' => ['nullable', 'boolean'],
            'guardian_can_receive_messages' => ['nullable', 'boolean'],
            'guardian_password' => ['nullable', 'string', 'min:8'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'student_password' => ['nullable', 'string', 'min:8'],
            'status' => ['required', Rule::in(['ativo', 'inativo'])],
        ]);
    }

    private function studentAttributes(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'class_id' => $validated['class_id'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_phone' => $validated['guardian_phone'],
            'guardian_email' => $validated['guardian_email'] ?? null,
            'status' => $validated['status'],
        ];
    }

    private function syncFamilyAccounts(Student $student, array $validated, User $operator): void
    {
        $schoolId = SchoolClass::query()->whereKey($student->class_id)->value('school_id') ?? $operator->school_id;
        $previousGuardianIds = $student->guardians()->pluck('users.id');
        $guardianEmail = $validated['guardian_email'] ?? null;
        $guardian = null;

        if ($guardianEmail) {
            $guardian = User::query()->where('email', $guardianEmail)->first();
            if ($guardian && $guardian->role !== 'responsavel') {
                throw ValidationException::withMessages([
                    'guardian_email' => 'Este e-mail já pertence a um perfil institucional.',
                ]);
            }
            if ($guardian && ! $guardian->is_active) {
                $guardian->update(['is_active' => true]);
            }
            if (! $guardian) {
                if (empty($validated['guardian_password'])) {
                    throw ValidationException::withMessages([
                        'guardian_password' => 'Defina uma senha inicial para criar o acesso do responsável.',
                    ]);
                }
                $guardian = User::create([
                    'name' => $validated['guardian_name'],
                    'email' => $guardianEmail,
                    'password' => $validated['guardian_password'],
                    'role' => 'responsavel',
                    'school_id' => $schoolId,
                    'must_change_password' => true,
                ]);
            } else {
                $guardian->update(['name' => $validated['guardian_name'], 'school_id' => $schoolId]);
            }
            $student->guardians()->sync([
                $guardian->id => [
                    'relationship' => $validated['guardian_relationship'],
                    'can_view_records' => (bool) ($validated['guardian_can_view_records'] ?? false),
                    'can_receive_messages' => (bool) ($validated['guardian_can_receive_messages'] ?? false),
                ],
            ]);
        } else {
            $student->guardians()->detach();
        }
        foreach ($previousGuardianIds as $previousGuardianId) {
            $previousGuardian = User::query()->find($previousGuardianId);
            if ($previousGuardian && ! $previousGuardian->guardedStudents()->exists()) {
                $previousGuardian->update(['is_active' => false]);
            }
        }

        $studentEmail = $validated['student_email'] ?? null;
        if (! $studentEmail) {
            if ($student->user_id) {
                $student->user()->update(['is_active' => false]);
                $student->update(['user_id' => null]);
            }

            return;
        }

        $studentUser = User::query()->where('email', $studentEmail)->first();
        if ($studentUser && $studentUser->role !== 'aluno') {
            throw ValidationException::withMessages([
                'student_email' => 'Este e-mail já pertence a outro perfil.',
            ]);
        }
        if ($studentUser && $studentUser->studentProfile()->where('id', '!=', $student->id)->exists()) {
            throw ValidationException::withMessages([
                'student_email' => 'Esta conta já está vinculada a outro estudante.',
            ]);
        }
        if ($student->user_id && $student->user_id !== $studentUser?->id) {
            $student->user()->update(['is_active' => false]);
        }
        if (! $studentUser) {
            if (empty($validated['student_password'])) {
                throw ValidationException::withMessages([
                    'student_password' => 'Defina uma senha inicial para criar o acesso do estudante.',
                ]);
            }
            $studentUser = User::create([
                'name' => $student->name,
                'email' => $studentEmail,
                'password' => $validated['student_password'],
                'role' => 'aluno',
                'school_id' => $schoolId,
                'must_change_password' => true,
            ]);
        } else {
            $studentUser->update(['name' => $student->name, 'school_id' => $schoolId, 'is_active' => true]);
        }

        $student->update(['user_id' => $studentUser->id]);
    }

    private function classesFor(Request $request)
    {
        return SchoolClass::query()
            ->with('school')
            ->when(! $request->user()->hasGlobalSchoolAccess(), fn ($query) => $query
                ->whereNotNull('school_id')
                ->where('school_id', $request->user()->school_id))
            ->orderBy('name')
            ->get();
    }

    private function ensureStudentIsInScope(Request $request, Student $student): void
    {
        if ($request->user()->hasGlobalSchoolAccess()) {
            return;
        }

        $class = $student->schoolClass;
        if (! $request->user()->school_id || $class?->school_id !== $request->user()->school_id) {
            abort(404);
        }
    }

    private function ensureClassIsInScope(Request $request, int $classId): void
    {
        if ($request->user()->hasGlobalSchoolAccess()) {
            return;
        }

        $classSchoolId = SchoolClass::query()->whereKey($classId)->value('school_id');
        if (! $request->user()->school_id || $classSchoolId !== $request->user()->school_id) {
            abort(403);
        }
    }
}
