<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EducationReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Carbon::setTestNow(Carbon::parse('2026-08-01 12:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_regional_report_compares_risk_and_engagement_rates_and_suppresses_small_groups(): void
    {
        $management = User::factory()->create(['role' => 'gestao']);
        $school = School::create([
            'name' => 'Escola Reservada',
            'municipality' => 'Município A',
            'region' => 'Norte',
        ]);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma Principal',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $announcement = Announcement::create([
            'user_id' => $management->id,
            'title' => 'Comunicado reservado',
            'content' => 'Conteúdo de teste.',
        ]);
        $attendanceRows = [];
        $guardianLinks = [];
        $studentIds = [];
        $guardianIds = [];

        for ($index = 1; $index <= 100; $index++) {
            $student = Student::create([
                'name' => sprintf('Estudante %03d', $index),
                'class_id' => $schoolClass->id,
                'guardian_name' => 'Responsável de teste',
                'guardian_phone' => '11999990000',
                'status' => 'ativo',
            ]);
            $guardian = User::factory()->create(['role' => 'responsavel']);
            $studentIds[] = $student->id;
            $guardianIds[] = $guardian->id;
            $guardianLinks[] = [
                'student_id' => $student->id,
                'user_id' => $guardian->id,
                'relationship' => 'responsável',
                'can_view_records' => true,
                'can_receive_messages' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            foreach ([2025, 2026] as $year) {
                $attendanceRows[] = [
                    'student_id' => $student->id,
                    'user_id' => $management->id,
                    'date' => "{$year}-06-01",
                    'status' => 'presente',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('student_guardians')->insert($guardianLinks);
        DB::table('attendances')->insert($attendanceRows);

        $alertRows = [];
        foreach (array_slice($studentIds, 0, 20) as $studentId) {
            $alertRows[] = $this->alertRow($studentId, 2025);
        }
        foreach (array_slice($studentIds, 0, 17) as $studentId) {
            $alertRows[] = $this->alertRow($studentId, 2026);
        }
        DB::table('alerts')->insert($alertRows);

        $readRows = [];
        foreach (array_slice($guardianIds, 0, 15) as $guardianId) {
            $readRows[] = [
                'announcement_id' => $announcement->id,
                'user_id' => $guardianId,
                'read_at' => '2026-07-01 12:00:00',
                'created_at' => '2026-07-01 12:00:00',
                'updated_at' => '2026-07-01 12:00:00',
            ];
        }
        DB::table('announcement_reads')->insert($readRows);

        $smallSchool = School::create([
            'name' => 'Escola da Região Pequena',
            'municipality' => 'Município B',
            'region' => 'Sul',
        ]);
        $smallClass = SchoolClass::create([
            'name' => 'Turma Pequena',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $smallSchool->id,
        ]);
        for ($index = 1; $index <= 9; $index++) {
            $student = Student::create([
                'name' => "Estudante pequeno {$index}",
                'class_id' => $smallClass->id,
                'guardian_name' => 'Responsável de teste',
                'guardian_phone' => '11999990001',
                'status' => 'ativo',
            ]);
            DB::table('attendances')->insert([
                'student_id' => $student->id,
                'user_id' => $management->id,
                'date' => '2026-06-01',
                'status' => 'presente',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($management)
            ->get(route('reports.regional', ['year' => 2026]))
            ->assertOk()
            ->assertSee('15,0%')
            ->assertSee('20,0%')
            ->assertSee('Dados suprimidos')
            ->assertDontSee('Região Pequena')
            ->assertDontSee('Estudante 001')
            ->assertSee('Meta de redução do risco (15%)')
            ->assertSee('Meta atingida')
            ->assertSee('não uma taxa de abandono escolar confirmado');

        $csv = $this->get(route('reports.regional.export', ['year' => 2026]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Norte;1;100;100;0;17;17,0;20,0;15,0;15,0', $csv);
        $this->assertStringContainsString('Dados suprimidos', $csv);
        $this->assertStringContainsString('Meta de redução do risco (15%)', $csv);
        $this->assertStringContainsString('Atingida', $csv);
        $this->assertStringNotContainsString('Região Pequena', $csv);
        $this->assertStringNotContainsString('Estudante 001', $csv);
        $this->assertStringNotContainsString('Escola Reservada', $csv);
    }

    public function test_regional_report_marks_the_reduction_goal_as_not_met_below_fifteen_percent(): void
    {
        $management = User::factory()->create(['role' => 'gestao']);
        $school = School::create([
            'name' => 'Escola Leste',
            'municipality' => 'Município C',
            'region' => 'Leste',
        ]);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma Leste',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $studentIds = [];
        $attendanceRows = [];

        for ($index = 1; $index <= 100; $index++) {
            $student = Student::create([
                'name' => sprintf('Estudante Leste %03d', $index),
                'class_id' => $schoolClass->id,
                'guardian_name' => 'Responsável de teste',
                'guardian_phone' => '11999990000',
                'status' => 'ativo',
            ]);
            $studentIds[] = $student->id;

            foreach ([2025, 2026] as $year) {
                $attendanceRows[] = [
                    'student_id' => $student->id,
                    'user_id' => $management->id,
                    'date' => "{$year}-06-01",
                    'status' => 'presente',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('attendances')->insert($attendanceRows);

        $alertRows = [];
        foreach (array_slice($studentIds, 0, 20) as $studentId) {
            $alertRows[] = $this->alertRow($studentId, 2025);
        }
        foreach (array_slice($studentIds, 0, 19) as $studentId) {
            $alertRows[] = $this->alertRow($studentId, 2026);
        }
        DB::table('alerts')->insert($alertRows);

        $this->actingAs($management)
            ->get(route('reports.regional', ['year' => 2026]))
            ->assertOk()
            ->assertSee('5,0%')
            ->assertSee('Meta não atingida');
    }

    private function alertRow(int $studentId, int $year): array
    {
        return [
            'student_id' => $studentId,
            'type' => 'evasao',
            'description' => 'Alerta automático de risco.',
            'first_absence_on' => "{$year}-05-15",
            'last_absence_on' => "{$year}-05-29",
            'is_resolved' => true,
            'resolved_at' => "{$year}-06-02 12:00:00",
            'created_at' => "{$year}-05-30 12:00:00",
            'updated_at' => "{$year}-06-02 12:00:00",
        ];
    }
}
