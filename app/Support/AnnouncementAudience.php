<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

class AnnouncementAudience
{
    public static function apply(Builder $query, User $user): Builder
    {
        $studentIds = match ($user->role) {
            'responsavel' => $user->guardedStudents()
                ->wherePivot('can_receive_messages', true)
                ->select('students.id'),
            'aluno' => Student::query()->where('user_id', $user->id)->select('id'),
            'professor' => Student::query()
                ->whereIn('class_id', $user->classes()->select('classes.id'))
                ->select('id'),
            default => Student::query()
                ->when(! $user->hasGlobalSchoolAccess(), fn ($students) => $students->whereHas(
                    'schoolClass',
                    fn ($classes) => $classes
                        ->whereNotNull('school_id')
                        ->where('school_id', $user->school_id),
                ))
                ->select('id'),
        };
        $classIds = match ($user->role) {
            'responsavel', 'aluno' => Student::query()->whereIn('id', $studentIds)->select('class_id'),
            'professor' => $user->classes()->select('classes.id'),
            default => SchoolClass::query()
                ->when(! $user->hasGlobalSchoolAccess(), fn ($classes) => $classes
                    ->whereNotNull('school_id')
                    ->where('school_id', $user->school_id))
                ->select('id'),
        };
        $schoolIds = match ($user->role) {
            'responsavel', 'aluno' => SchoolClass::query()
                ->whereIn('id', $classIds)
                ->whereNotNull('school_id')
                ->select('school_id'),
            'professor' => $user->classes()->whereNotNull('school_id')->select('school_id'),
            default => School::query()
                ->when(! $user->hasGlobalSchoolAccess(), fn ($schools) => $schools->whereKey($user->school_id))
                ->select('id'),
        };

        return $query->where(function (Builder $audience) use ($classIds, $schoolIds, $studentIds, $user): void {
            $audience->where(function (Builder $global): void {
                $global->whereNull('target_class_id')
                    ->whereNull('target_school_id')
                    ->whereNull('target_student_id');
            })
                ->orWhere('user_id', $user->id)
                ->orWhereIn('target_class_id', $classIds)
                ->orWhereIn('target_student_id', $studentIds)
                ->orWhereIn('target_school_id', $schoolIds);
        });
    }

    public static function canSee(User $user, Announcement $announcement): bool
    {
        return self::apply(Announcement::query()->whereKey($announcement->id), $user)->exists();
    }

    public static function guardianEngagement(Announcement $announcement): array
    {
        $recipientIds = self::guardianRecipientIds($announcement);
        $recipientCount = (clone $recipientIds)->distinct()->count('users.id');
        $readCount = DB::table('announcement_reads')
            ->where('announcement_id', $announcement->id)
            ->whereIn('user_id', $recipientIds)
            ->distinct()
            ->count('user_id');

        return [
            'recipients' => $recipientCount,
            'reads' => $readCount,
            'percentage' => $recipientCount > 0 ? round(($readCount / $recipientCount) * 100, 1) : null,
        ];
    }

    private static function guardianRecipientIds(Announcement $announcement): QueryBuilder
    {
        $students = Student::query()->where('status', 'ativo');
        if ($announcement->target_student_id) {
            $students->whereKey($announcement->target_student_id);
        } elseif ($announcement->target_class_id) {
            $students->where('class_id', $announcement->target_class_id);
        } elseif ($announcement->target_school_id) {
            $students->whereHas('schoolClass', fn ($query) => $query->where('school_id', $announcement->target_school_id));
        }

        return DB::table('student_guardians as links')
            ->join('users', 'users.id', '=', 'links.user_id')
            ->whereIn('links.student_id', $students->select('students.id'))
            ->where('links.can_receive_messages', true)
            ->where('users.role', 'responsavel')
            ->where('users.is_active', true)
            ->select('users.id');
    }
}
