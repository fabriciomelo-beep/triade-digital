<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceAlertObserverTest extends TestCase
{
    use RefreshDatabase;

    public function test_three_latest_recorded_attendance_dates_create_one_open_alert_and_updates_are_checked(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $student = Student::create([
            'name' => 'Aluno Teste',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '11999999999',
            'status' => 'ativo',
        ]);

        $this->createAttendance($student, $teacher, '2026-10-01', 'ausente');
        $this->createAttendance($student, $teacher, '2026-11-17', 'ausente');
        $thirdAttendance = $this->createAttendance($student, $teacher, '2026-12-03', 'presente');

        $this->assertDatabaseCount('alerts', 0);

        $thirdAttendance->update(['status' => 'ausente']);
        $this->assertDatabaseHas('alerts', [
            'student_id' => $student->id,
            'type' => 'evasao',
            'is_resolved' => false,
            'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
        ]);

        $this->createAttendance($student, $teacher, '2026-12-04', 'ausente');
        $this->assertDatabaseCount('alerts', 1);

        Alert::query()->where('student_id', $student->id)->update(['is_resolved' => true]);
        $this->createAttendance($student, $teacher, '2026-12-05', 'ausente');

        $this->assertDatabaseCount('alerts', 2);
        $this->assertDatabaseHas('alerts', [
            'student_id' => $student->id,
            'type' => 'evasao',
            'is_resolved' => false,
        ]);
    }

    public function test_moving_a_frequency_recalculates_alerts_for_both_students(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create(['name' => 'Turma B', 'year' => 2026, 'shift' => 'tarde']);
        $student = $this->createStudent($schoolClass, 'Aluno A');
        $otherStudent = $this->createStudent($schoolClass, 'Aluno B');

        $this->createAttendance($student, $teacher, '2026-12-01', 'ausente');
        $this->createAttendance($student, $teacher, '2026-12-02', 'ausente');
        $attendance = $this->createAttendance($student, $teacher, '2026-12-03', 'ausente');

        $alert = Alert::query()->where('student_id', $student->id)->firstOrFail();
        $attendance->update(['student_id' => $otherStudent->id]);

        $this->assertDatabaseHas('alerts', [
            'id' => $alert->id,
            'is_resolved' => true,
        ]);
        $this->assertDatabaseMissing('alerts', [
            'student_id' => $otherStudent->id,
            'is_resolved' => false,
        ]);
    }

    private function createStudent(SchoolClass $schoolClass, string $name): Student
    {
        return Student::create([
            'name' => $name,
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '11999999999',
            'status' => 'ativo',
        ]);
    }

    private function createAttendance(Student $student, User $teacher, string $date, string $status): Attendance
    {
        return Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => $date,
            'status' => $status,
        ]);
    }
}
