<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassContent;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentOccurrence;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassJournalController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'date' => ['nullable', 'date'],
        ]);
        $classes = $request->user()->classes()->orderBy('classes.name')->get();
        $selectedClass = null;
        $students = collect();
        $contents = collect();
        $grades = collect();
        $occurrences = collect();
        $date = $validated['date'] ?? today()->toDateString();

        if (isset($validated['class_id'])) {
            $selectedClass = $classes->firstWhere('id', $validated['class_id']);
            abort_unless($selectedClass, 404);
            $students = $selectedClass->students()->where('status', 'ativo')->orderBy('name')->get();
            $contents = ClassContent::query()
                ->where('class_id', $selectedClass->id)
                ->whereDate('date', $date)
                ->latest()
                ->get();
            $grades = Grade::query()
                ->with('student')
                ->whereIn('student_id', $students->modelKeys())
                ->latest('date')
                ->limit(50)
                ->get();
            $occurrences = StudentOccurrence::query()
                ->with('student')
                ->whereIn('student_id', $students->modelKeys())
                ->whereDate('date', $date)
                ->latest()
                ->get();
        }

        return view('teacher.journal.index', compact(
            'classes',
            'contents',
            'date',
            'grades',
            'occurrences',
            'selectedClass',
            'students',
        ));
    }

    public function storeContent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
        ]);
        $schoolClass = $this->assignedClass($request, (int) $validated['class_id']);
        ClassContent::create($validated + ['user_id' => $request->user()->id]);

        return redirect()->route('attendance.journal.index', ['class_id' => $schoolClass->id, 'date' => $validated['date']])
            ->with('status', 'Conteúdo da aula registrado.');
    }

    public function storeGrade(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'date' => ['required', 'date'],
            'subject' => ['required', 'string', 'max:120'],
            'assessment' => ['required', 'string', 'max:255'],
            'grade' => ['required', 'numeric', 'min:0', 'max:10'],
        ]);
        $student = Student::query()->findOrFail($validated['student_id']);
        $this->assignedClass($request, $student->class_id);
        Grade::create($validated + ['user_id' => $request->user()->id]);

        return redirect()->route('attendance.journal.index', [
            'class_id' => $student->class_id,
            'date' => $validated['date'],
        ])->with('status', 'Nota registrada.');
    }

    public function storeOccurrence(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'date' => ['required', 'date'],
            'type' => ['required', Rule::in(['participacao', 'aprendizagem', 'convivencia', 'outro'])],
            'description' => ['required', 'string', 'max:3000'],
        ]);
        $student = Student::query()->findOrFail($validated['student_id']);
        $this->assignedClass($request, $student->class_id);
        StudentOccurrence::create($validated + ['user_id' => $request->user()->id]);

        return redirect()->route('attendance.journal.index', [
            'class_id' => $student->class_id,
            'date' => $validated['date'],
        ])->with('status', 'Ocorrência pedagógica registrada.');
    }

    private function assignedClass(Request $request, int $classId): SchoolClass
    {
        return $request->user()->classes()->whereKey($classId)->firstOrFail();
    }
}
