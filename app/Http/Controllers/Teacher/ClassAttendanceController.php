<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'date' => ['nullable', 'date'],
        ]);

        $classes = $request->user()->classes()
            ->withCount(['students as active_students_count' => fn ($query) => $query->where('status', 'ativo')])
            ->orderBy('classes.name')
            ->get();
        $date = $validated['date'] ?? today()->toDateString();
        $selectedClass = null;
        $students = collect();
        $attendanceByStudent = collect();
        $attendanceStatuses = collect();
        $attendanceCounts = ['presente' => 0, 'ausente' => 0, 'justificada' => 0];

        if (isset($validated['class_id'])) {
            $selectedClass = $classes->firstWhere('id', $validated['class_id']);

            abort_unless($selectedClass, 404);

            $students = $selectedClass->students()
                ->where('status', 'ativo')
                ->orderBy('name')
                ->get();
            $attendanceByStudent = Attendance::query()
                ->whereIn('student_id', $students->modelKeys())
                ->whereDate('date', $date)
                ->orderBy('id')
                ->get()
                ->keyBy('student_id');
            $attendanceStatuses = $students->mapWithKeys(function (Student $student) use ($request, $attendanceByStudent): array {
                $storedStatus = $attendanceByStudent->get($student->id)?->status ?? 'presente';
                $status = $request->session()->getOldInput('attendances.'.$student->id, $storedStatus);

                if (! in_array($status, ['presente', 'ausente', 'justificada'], true)) {
                    $status = 'presente';
                }

                return [$student->id => $status];
            });
            $attendanceCounts = array_merge($attendanceCounts, $attendanceStatuses->countBy()->all());
        }

        return view('teacher.attendance.index', compact(
            'attendanceCounts',
            'attendanceByStudent',
            'attendanceStatuses',
            'classes',
            'date',
            'selectedClass',
            'students',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'date' => ['required', 'date'],
            'attendances' => ['required', 'array'],
            'attendances.*' => ['required', Rule::in(['presente', 'ausente', 'justificada'])],
        ]);

        $schoolClass = $request->user()->classes()
            ->where('classes.id', $validated['class_id'])
            ->firstOrFail();
        $studentIds = $schoolClass->students()
            ->where('status', 'ativo')
            ->pluck('students.id')
            ->all();
        $submittedIds = array_map('intval', array_keys($validated['attendances']));

        if (array_diff($studentIds, $submittedIds) !== [] || array_diff($submittedIds, $studentIds) !== []) {
            return back()
                ->withErrors(['attendances' => 'A chamada deve incluir todos os alunos ativos da turma.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated, $studentIds): void {
            foreach ($studentIds as $studentId) {
                $attendance = Attendance::query()
                    ->where('student_id', $studentId)
                    ->whereDate('date', $validated['date'])
                    ->latest('id')
                    ->first();

                if ($attendance) {
                    $attendance->update([
                        'user_id' => $request->user()->id,
                        'status' => $validated['attendances'][$studentId],
                    ]);

                    continue;
                }

                Attendance::create([
                    'student_id' => $studentId,
                    'user_id' => $request->user()->id,
                    'date' => $validated['date'],
                    'status' => $validated['attendances'][$studentId],
                ]);
            }
        });

        return redirect()
            ->route('attendance.index', ['class_id' => $schoolClass->id, 'date' => $validated['date']])
            ->with('status', 'Chamada salva com sucesso.');
    }
}
