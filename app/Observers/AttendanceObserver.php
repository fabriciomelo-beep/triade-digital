<?php

namespace App\Observers;

use App\Models\Alert;
use App\Models\Attendance;

class AttendanceObserver
{
    public function created(Attendance $attendance): void
    {
        $this->createAlertForAbsenceStreak($attendance->student_id);
    }

    public function updated(Attendance $attendance): void
    {
        $studentIds = array_unique([
            (int) $attendance->getOriginal('student_id'),
            (int) $attendance->student_id,
        ]);

        foreach ($studentIds as $studentId) {
            $this->createAlertForAbsenceStreak($studentId);
        }
    }

    private function createAlertForAbsenceStreak(int $studentId): void
    {
        $latestIds = Attendance::query()
            ->where('student_id', $studentId)
            ->selectRaw('MAX(id) as latest_id')
            ->groupBy('date')
            ->orderByDesc('date')
            ->limit(3)
            ->pluck('latest_id');

        $latestRecords = Attendance::query()
            ->whereIn('id', $latestIds)
            ->orderBy('date')
            ->get(['status', 'date']);

        if ($latestRecords->count() !== 3 || $latestRecords->contains(fn (Attendance $record) => $record->status !== 'ausente')) {
            Alert::query()
                ->where('student_id', $studentId)
                ->where('type', 'evasao')
                ->where('is_resolved', false)
                ->update(['is_resolved' => true, 'resolved_at' => now()]);

            return;
        }

        $alert = Alert::query()->firstOrCreate(
            [
                'student_id' => $studentId,
                'type' => 'evasao',
                'is_resolved' => false,
            ],
            [
                'first_absence_on' => $latestRecords->first()->date,
                'last_absence_on' => $latestRecords->last()->date,
                'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
            ],
        );
        $alert->update([
            'first_absence_on' => $latestRecords->first()->date,
            'last_absence_on' => $latestRecords->last()->date,
            'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
        ]);
    }
}
