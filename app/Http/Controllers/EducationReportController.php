<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Attendance;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EducationReportController extends Controller
{
    private const MINIMUM_GROUP_SIZE = 10;

    private const TARGET_RISK_REDUCTION_PERCENT = 15;

    public function index(Request $request): View
    {
        $validated = $request->validate(['year' => ['nullable', 'integer', 'min:2000', 'max:2100']]);
        $year = $validated['year'] ?? now()->year;
        $regions = School::query()
            ->select('region')
            ->groupBy('region')
            ->orderBy('region')
            ->get()
            ->map(fn (School $school) => $this->regionMetrics($school->region, $year));

        $riskReductionTarget = self::TARGET_RISK_REDUCTION_PERCENT;

        return view('reports.regional', compact('regions', 'riskReductionTarget', 'year'));
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate(['year' => ['nullable', 'integer', 'min:2000', 'max:2100']]);
        $year = $validated['year'] ?? now()->year;
        $regions = School::query()
            ->select('region')
            ->groupBy('region')
            ->orderBy('region')
            ->get()
            ->map(fn (School $school) => $this->regionMetrics($school->region, $year));

        return response()->streamDownload(function () use ($regions): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('Não foi possível gerar o arquivo CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Região',
                'Escolas',
                'Estudantes com frequência no ano',
                'Frequências registradas',
                'Ausências registradas',
                'Estudantes com alerta de risco',
                'Taxa de risco no ano (%)',
                'Taxa de risco no ano anterior (%)',
                'Redução do risco (%)',
                'Engajamento familiar (%)',
                sprintf('Meta de redução do risco (%s%%)', self::TARGET_RISK_REDUCTION_PERCENT),
            ], ';');

            foreach ($regions as $region) {
                fputcsv($output, [
                    $region['region'],
                    $region['schools'] ?? '',
                    $region['students'] ?? '',
                    $region['attendance_records'] ?? '',
                    $region['absences'] ?? '',
                    $region['risk_alert_students'] ?? '',
                    $this->formatRateForCsv($region['risk_rate']),
                    $this->formatRateForCsv($region['previous_risk_rate']),
                    $this->formatRateForCsv($region['risk_reduction']),
                    $this->formatRateForCsv($region['family_engagement_rate']),
                    $region['risk_reduction_goal_met'] === null
                        ? 'Sem dados'
                        : ($region['risk_reduction_goal_met'] ? 'Atingida' : 'Não atingida'),
                ], ';');
            }

            fclose($output);
        }, "indicadores-regionais-{$year}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function regionMetrics(?string $region, int $year): array
    {
        $schoolIds = School::query()->where('region', $region)->select('id');
        $classIds = SchoolClass::query()->whereIn('school_id', $schoolIds)->select('id');
        $studentIds = Student::query()->whereIn('class_id', $classIds)->select('id');
        $currentYear = $this->yearMetrics($studentIds, $year);
        $previousYear = $this->yearMetrics($studentIds, $year - 1);

        if ($currentYear['students'] < self::MINIMUM_GROUP_SIZE) {
            return [
                'region' => 'Dados suprimidos',
                'suppressed' => true,
                'schools' => null,
                'students' => null,
                'attendance_records' => null,
                'absences' => null,
                'risk_alert_students' => null,
                'risk_rate' => null,
                'previous_risk_rate' => null,
                'risk_reduction' => null,
                'risk_reduction_goal_met' => null,
                'family_engagement_rate' => null,
            ];
        }

        $riskRate = $this->protectedRiskRate($currentYear);
        $previousRiskRate = $previousYear['students'] >= self::MINIMUM_GROUP_SIZE
            ? $this->protectedRiskRate($previousYear)
            : null;
        $riskReduction = $riskRate !== null && $previousRiskRate !== null && $previousRiskRate > 0
            ? round((($previousRiskRate - $riskRate) / $previousRiskRate) * 100, 1)
            : null;
        $riskReductionGoalMet = $riskReduction !== null
            ? $riskReduction >= self::TARGET_RISK_REDUCTION_PERCENT
            : null;

        return [
            'region' => $region ?: 'Não informada',
            'suppressed' => false,
            'schools' => (clone $schoolIds)->count(),
            'students' => $currentYear['students'],
            'attendance_records' => $currentYear['attendance_records'],
            'absences' => $currentYear['absences'],
            'risk_alert_students' => $this->protectedRiskCount($currentYear),
            'risk_rate' => $riskRate,
            'previous_risk_rate' => $previousRiskRate,
            'risk_reduction' => $riskReduction,
            'risk_reduction_goal_met' => $riskReductionGoalMet,
            'family_engagement_rate' => $this->protectedEngagementRate($currentYear),
        ];
    }

    private function yearMetrics(Builder $regionalStudentIds, int $year): array
    {
        $attendanceQuery = Attendance::query()
            ->whereYear('date', $year)
            ->whereIn('student_id', clone $regionalStudentIds);
        $studentsWithAttendance = (clone $attendanceQuery)
            ->select('student_id')
            ->distinct();
        $studentCount = (clone $attendanceQuery)->distinct()->count('student_id');
        $riskStudentCount = Alert::query()
            ->where('type', 'evasao')
            ->whereYear('created_at', $year)
            ->whereIn('student_id', $studentsWithAttendance)
            ->distinct()
            ->count('student_id');
        $guardianIds = DB::table('student_guardians as links')
            ->join('users as guardians', 'guardians.id', '=', 'links.user_id')
            ->whereIn('links.student_id', $studentsWithAttendance)
            ->where('links.can_receive_messages', true)
            ->where('guardians.role', 'responsavel')
            ->where('guardians.is_active', true);
        $guardianCount = (clone $guardianIds)->distinct()->count('guardians.id');
        $engagedGuardianCount = DB::table('announcement_reads as reads')
            ->join('announcements', 'announcements.id', '=', 'reads.announcement_id')
            ->join('users as guardians', 'guardians.id', '=', 'reads.user_id')
            ->join('student_guardians as links', 'links.user_id', '=', 'guardians.id')
            ->join('students', 'students.id', '=', 'links.student_id')
            ->join('classes', 'classes.id', '=', 'students.class_id')
            ->whereIn('students.id', $studentsWithAttendance)
            ->where('links.can_receive_messages', true)
            ->where('guardians.role', 'responsavel')
            ->where('guardians.is_active', true)
            ->whereYear('reads.read_at', $year)
            ->whereYear('announcements.created_at', $year)
            ->where(function ($audience): void {
                $audience->where(function ($global): void {
                    $global->whereNull('announcements.target_class_id')
                        ->whereNull('announcements.target_school_id')
                        ->whereNull('announcements.target_student_id');
                })
                    ->orWhereColumn('announcements.target_student_id', 'students.id')
                    ->orWhereColumn('announcements.target_class_id', 'students.class_id')
                    ->orWhereColumn('announcements.target_school_id', 'classes.school_id');
            })
            ->distinct()
            ->count('guardians.id');

        return [
            'students' => $studentCount,
            'attendance_records' => (clone $attendanceQuery)->count(),
            'absences' => (clone $attendanceQuery)->where('status', 'ausente')->count(),
            'risk_students' => $riskStudentCount,
            'risk_rate' => $studentCount > 0 ? round(($riskStudentCount / $studentCount) * 100, 1) : null,
            'guardian_count' => $guardianCount,
            'engaged_guardians' => $engagedGuardianCount,
            'engagement_rate' => $guardianCount > 0
                ? round(($engagedGuardianCount / $guardianCount) * 100, 1)
                : null,
        ];
    }

    private function protectedRiskRate(array $metrics): ?float
    {
        $riskStudents = $metrics['risk_students'];
        $otherStudents = $metrics['students'] - $riskStudents;

        if (($riskStudents > 0 && $riskStudents < self::MINIMUM_GROUP_SIZE)
            || ($otherStudents > 0 && $otherStudents < self::MINIMUM_GROUP_SIZE)) {
            return null;
        }

        return $metrics['risk_rate'];
    }

    private function protectedRiskCount(array $metrics): int|string|null
    {
        $riskStudents = $metrics['risk_students'];
        $otherStudents = $metrics['students'] - $riskStudents;

        if ($riskStudents > 0 && $riskStudents < self::MINIMUM_GROUP_SIZE) {
            return '<10';
        }

        return $otherStudents > 0 && $otherStudents < self::MINIMUM_GROUP_SIZE
            ? null
            : $riskStudents;
    }

    private function protectedEngagementRate(array $metrics): ?float
    {
        $engaged = $metrics['engaged_guardians'];
        $notEngaged = $metrics['guardian_count'] - $engaged;

        if ($metrics['guardian_count'] < self::MINIMUM_GROUP_SIZE
            || ($engaged > 0 && $engaged < self::MINIMUM_GROUP_SIZE)
            || ($notEngaged > 0 && $notEngaged < self::MINIMUM_GROUP_SIZE)) {
            return null;
        }

        return $metrics['engagement_rate'];
    }

    private function formatRateForCsv(?float $rate): string
    {
        return $rate === null ? '' : number_format($rate, 1, ',', '');
    }
}
