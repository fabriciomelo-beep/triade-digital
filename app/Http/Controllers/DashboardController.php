<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\AlertFollowup;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\ChatConversation;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\AnnouncementAudience;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $activeStudentsQuery = Student::query()->where('status', 'ativo');
        if (! $user->hasGlobalSchoolAccess()) {
            $activeStudentsQuery->whereHas('schoolClass', fn ($query) => $query
                ->whereNotNull('school_id')
                ->where('school_id', $user->school_id));
        }
        $activeStudents = $activeStudentsQuery->count();
        $openAlertsQuery = Alert::query()->where('is_resolved', false);
        if (! $user->hasGlobalSchoolAccess()) {
            $openAlertsQuery->whereHas('student.schoolClass', fn ($query) => $query
                ->whereNotNull('school_id')
                ->where('school_id', $user->school_id));
        }
        $openAlerts = $openAlertsQuery->count();
        $classCountQuery = SchoolClass::query();
        if (! $user->hasGlobalSchoolAccess()) {
            $classCountQuery->whereNotNull('school_id')->where('school_id', $user->school_id);
        }
        $classCount = $classCountQuery->count();
        $announcementCount = AnnouncementAudience::apply(Announcement::query(), $user)->count();
        $unreadAnnouncements = AnnouncementAudience::apply(Announcement::query(), $user)
            ->whereDoesntHave('reads', fn ($query) => $query->where('user_id', $user->id))
            ->count();
        $classes = collect();
        $recentAlerts = collect();

        $stats = match ($user->role) {
            'professor' => $this->professorStats($user, $classes),
            'coordenacao' => [
                ['label' => 'Alertas em aberto', 'value' => $openAlerts, 'icon' => 'bi-exclamation-triangle', 'tone' => 'danger'],
                ['label' => 'Alunos ativos', 'value' => $activeStudents, 'icon' => 'bi-people', 'tone' => 'primary'],
                ['label' => 'Faltas sem justificativa neste mês', 'value' => Attendance::query()
                    ->where('status', 'ausente')
                    ->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
                    ->whereHas('student.schoolClass', fn ($query) => $query
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id))
                    ->count(), 'icon' => 'bi-calendar-x', 'tone' => 'warning'],
                ['label' => 'Notificações às famílias neste mês', 'value' => AlertFollowup::query()
                    ->where('action', 'notificacao_no_portal')
                    ->whereBetween('contacted_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->whereHas('alert.student.schoolClass', fn ($query) => $query
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id))
                    ->count(), 'icon' => 'bi-chat-dots', 'tone' => 'success'],
            ],
            'direcao' => [
                ['label' => 'Comunicados publicados', 'value' => $announcementCount, 'icon' => 'bi-megaphone', 'tone' => 'primary'],
                ['label' => 'Alunos ativos', 'value' => $activeStudents, 'icon' => 'bi-people', 'tone' => 'success'],
                ['label' => 'Turmas cadastradas', 'value' => $classCount, 'icon' => 'bi-building', 'tone' => 'info'],
            ],
            'secretaria' => [
                ['label' => 'Alunos ativos', 'value' => $activeStudents, 'icon' => 'bi-people', 'tone' => 'primary'],
                ['label' => 'Turmas cadastradas', 'value' => $classCount, 'icon' => 'bi-building', 'tone' => 'success'],
                ['label' => 'Comunicados publicados', 'value' => $announcementCount, 'icon' => 'bi-megaphone', 'tone' => 'info'],
            ],
            'responsavel' => [
                ['label' => 'Estudantes vinculados', 'value' => $user->guardedStudents()->count(), 'icon' => 'bi-people', 'tone' => 'primary'],
                ['label' => 'Comunicados não lidos', 'value' => $unreadAnnouncements, 'icon' => 'bi-megaphone', 'tone' => 'danger'],
                ['label' => 'Conversas institucionais', 'value' => ChatConversation::query()
                    ->where('guardian_id', $user->id)
                    ->whereIn('student_id', $user->guardedStudents()
                        ->wherePivot('can_receive_messages', true)
                        ->select('students.id'))
                    ->count(), 'icon' => 'bi-chat-dots', 'tone' => 'info'],
            ],
            'aluno' => [
                ['label' => 'Comunicados não lidos', 'value' => $unreadAnnouncements, 'icon' => 'bi-megaphone', 'tone' => 'danger'],
                ['label' => 'Tópicos de estudo', 'value' => $user->forumTopics()->count(), 'icon' => 'bi-chat-square-text', 'tone' => 'primary'],
                ['label' => 'Meu perfil', 'value' => $user->studentProfile()->exists() ? 1 : 0, 'icon' => 'bi-person-check', 'tone' => 'success'],
            ],
            default => [
                ['label' => 'Alunos ativos', 'value' => $activeStudents, 'icon' => 'bi-people', 'tone' => 'primary'],
                ['label' => 'Turmas cadastradas', 'value' => $classCount, 'icon' => 'bi-building', 'tone' => 'success'],
                ['label' => 'Alertas em aberto', 'value' => $openAlerts, 'icon' => 'bi-exclamation-triangle', 'tone' => 'danger'],
            ],
        };

        if ($user->role === 'coordenacao') {
            $recentAlerts = Alert::query()
                ->with(['student.schoolClass'])
                ->where('is_resolved', false)
                ->whereHas(
                    'student.schoolClass',
                    fn ($classQuery) => $classQuery
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id),
                )
                ->latest()
                ->limit(5)
                ->get();
        }

        $recentAnnouncements = AnnouncementAudience::apply(Announcement::query(), $user)
            ->with(['user', 'targetClass'])
            ->latest()
            ->limit(3)
            ->get();

        $roleTitle = [
            'professor' => 'Professor',
            'coordenacao' => 'Coordenação pedagógica',
            'direcao' => 'Direção escolar',
            'secretaria' => 'Secretaria escolar',
            'gestao' => 'Gestão',
            'administrador' => 'Administrador',
            'responsavel' => 'Área da família',
            'aluno' => 'Área do estudante',
        ][$user->role] ?? 'Equipe escolar';

        return view('dashboard.index', compact(
            'classes',
            'recentAlerts',
            'recentAnnouncements',
            'roleTitle',
            'stats',
        ));
    }

    private function professorStats(User $user, Collection &$classes): array
    {
        $classes = $user->classes()
            ->withCount(['students as active_students_count' => fn ($query) => $query->where('status', 'ativo')])
            ->orderBy('classes.name')
            ->get();

        $classIds = $classes->modelKeys();
        $studentCount = Student::query()
            ->whereIn('class_id', $classIds)
            ->where('status', 'ativo')
            ->count();
        $attendanceCount = Attendance::query()
            ->whereDate('date', today())
            ->whereHas('student', fn ($query) => $query->whereIn('class_id', $classIds))
            ->count();

        return [
            ['label' => 'Minhas turmas', 'value' => $classes->count(), 'icon' => 'bi-building', 'tone' => 'primary'],
            ['label' => 'Alunos ativos', 'value' => $studentCount, 'icon' => 'bi-people', 'tone' => 'success'],
            ['label' => 'Registros de hoje', 'value' => $attendanceCount, 'icon' => 'bi-calendar-check', 'tone' => 'info'],
        ];
    }
}
