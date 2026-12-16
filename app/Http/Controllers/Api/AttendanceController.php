<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    /**
     * @group Frequência
     *
     * Lista o histórico no escopo de turma do professor ou da escola da equipe; Administradores consultam toda a rede.
     *
     * @authenticated
     *
     * @queryParam per_page integer Número de itens por página. Example: 15
     *
     * @response 200 {"data":[{"id":1,"student_id":1,"user_id":1,"date":"2026-12-03","status":"presente"}],"links":{},"meta":{}}
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $user = $request->user();
        $attendances = Attendance::with(['student.schoolClass', 'user']);

        if ($user->role === 'professor') {
            $attendances->whereHas('student', function ($query) use ($request) {
                $query->whereIn('class_id', $request->user()->classes()->select('classes.id'));
            });
            if ($user->school_id) {
                $attendances->whereHas('student.schoolClass', fn ($query) => $query->where('school_id', $user->school_id));
            }
        } elseif (! $user->hasGlobalSchoolAccess()) {
            $attendances->whereHas('student.schoolClass', fn ($query) => $query
                ->whereNotNull('school_id')
                ->where('school_id', $user->school_id));
        }

        return response()->json($attendances->latest('date')->paginate($validated['per_page'] ?? 15));
    }

    /**
     * @group Frequência
     *
     * Lança a frequência de um aluno. Permitido somente para Professor e apenas em suas turmas.
     *
     * @authenticated
     *
     * @bodyParam student_id integer required ID do aluno. Example: 1
     * @bodyParam date date required Data da chamada (YYYY-MM-DD). Example: 2026-12-03
     * @bodyParam status string required presente, ausente ou justificada. Example: presente
     *
     * @response 201 {"id":1,"student_id":1,"user_id":1,"date":"2026-12-03","status":"presente"}
     * @response 200 Um registro existente do mesmo aluno e data foi atualizado.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'date' => ['required', 'date'],
            'status' => ['required', Rule::in(['presente', 'ausente', 'justificada'])],
        ]);

        $this->ensureUserHasStudentScope($request, $validated['student_id']);

        [$attendance, $created] = DB::transaction(function () use ($request, $validated): array {
            Student::query()
                ->whereKey($validated['student_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $attendance = Attendance::query()
                ->where('student_id', $validated['student_id'])
                ->whereDate('date', $validated['date'])
                ->lockForUpdate()
                ->first();

            if ($attendance) {
                $attendance->update([
                    'user_id' => $request->user()->id,
                    'status' => $validated['status'],
                ]);

                return [$attendance, false];
            }

            return [
                Attendance::create([
                    ...$validated,
                    'user_id' => $request->user()->id,
                ]),
                true,
            ];
        });

        return response()->json($attendance->load(['student', 'user']), $created ? 201 : 200);
    }

    /**
     * @group Frequência
     *
     * Exibe um registro dentro do escopo autorizado do perfil autenticado; Administradores podem consultar registros de toda a rede.
     *
     * @authenticated
     *
     * @urlParam attendance integer required ID do registro. Example: 1
     *
     * @response 200 {"id":1,"student_id":1,"user_id":1,"date":"2026-12-03","status":"presente"}
     */
    public function show(Request $request, Attendance $attendance): JsonResponse
    {
        $this->ensureUserHasStudentScope($request, $attendance->student_id);

        return response()->json($attendance->load(['student', 'user']));
    }

    /**
     * @group Frequência
     *
     * Corrige um registro de frequência. Permitido somente para Professor e apenas em suas turmas.
     *
     * @authenticated
     *
     * @urlParam attendance integer required ID do registro. Example: 1
     *
     * @bodyParam student_id integer ID do aluno. Example: 1
     * @bodyParam date date Data da chamada. Example: 2026-12-03
     * @bodyParam status string presente, ausente ou justificada. Example: ausente
     *
     * @response 200 {"id":1,"student_id":1,"user_id":1,"date":"2026-12-03","status":"ausente"}
     */
    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['sometimes', 'required', 'integer', 'exists:students,id'],
            'date' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', Rule::in(['presente', 'ausente', 'justificada'])],
        ]);

        $studentId = (int) ($validated['student_id'] ?? $attendance->student_id);
        $date = $validated['date'] ?? $attendance->date->toDateString();
        $this->ensureUserHasStudentScope($request, $studentId);

        $duplicateExists = Attendance::query()
            ->where('student_id', $studentId)
            ->whereDate('date', $date)
            ->where('id', '!=', $attendance->id)
            ->exists();

        if ($duplicateExists) {
            throw ValidationException::withMessages([
                'date' => 'Já existe uma frequência para este estudante nesta data.',
            ]);
        }

        $attendance->update($validated);

        return response()->json($attendance->fresh()->load(['student', 'user']));
    }

    private function ensureUserHasStudentScope(Request $request, int $studentId): void
    {
        $user = $request->user();
        $student = Student::query()->with('schoolClass')->find($studentId);
        $isAssigned = $student && match ($user->role) {
            'professor' => $user->classes()->whereKey($student->class_id)->exists()
                && (! $user->school_id || $student->schoolClass?->school_id === $user->school_id),
            'gestao', 'administrador' => true,
            default => $user->school_id !== null
                && $student->schoolClass?->school_id === $user->school_id,
        };

        if (! $isAssigned) {
            abort(404);
        }
    }
}
