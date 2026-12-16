<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StudentPortalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $students = match ($user->role) {
            'responsavel' => $user->guardedStudents()->wherePivot('can_view_records', true)->with('schoolClass')->get(),
            'aluno' => Student::query()->with('schoolClass')->where('user_id', $user->id)->get(),
            default => abort(403),
        };

        return view('students.portal', compact('students'));
    }

    public function reportCard(Request $request, Student $student): View
    {
        $this->authorizeReportCardAccess($request, $student);
        $reportCard = $this->reportCardData($student);

        return view('students.report-card', $reportCard);
    }

    public function downloadReportCard(Request $request, Student $student): Response
    {
        $this->authorizeReportCardAccess($request, $student);
        $reportCard = $this->reportCardData($student);

        return Pdf::loadView('students.report-card-pdf', $reportCard)
            ->setPaper('a4', 'portrait')
            ->download("boletim-aluno-{$student->id}.pdf");
    }

    private function authorizeReportCardAccess(Request $request, Student $student): void
    {
        $user = $request->user();
        $authorized = match ($user->role) {
            'responsavel' => $user->guardedStudents()
                ->where('students.id', $student->id)
                ->wherePivot('can_view_records', true)
                ->exists(),
            'aluno' => $student->user_id === $user->id,
            'professor' => $user->classes()->whereKey($student->class_id)->exists(),
            default => $user->hasGlobalSchoolAccess()
                || ($user->school_id !== null
                    && $student->schoolClass()
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id)
                        ->exists()),
        };
        abort_unless($authorized, 404);
    }

    private function reportCardData(Student $student): array
    {
        $student->load(['schoolClass.school', 'attendances' => fn ($query) => $query->orderByDesc('date'), 'grades' => fn ($query) => $query->orderByDesc('date')]);
        $attendanceSummary = $student->attendances
            ->groupBy('status')
            ->map->count();

        return compact('attendanceSummary', 'student');
    }
}
