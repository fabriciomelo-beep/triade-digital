<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ApiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_login_and_receive_a_bearer_token(): void
    {
        $user = User::factory()->create(['role' => 'secretaria']);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.role', 'secretaria')
            ->assertJsonStructure(['token', 'token_type', 'user']);
    }

    public function test_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create(['role' => 'secretaria']);
        $token = $user->createToken('test')->plainTextToken;
        [$tokenId] = explode('|', $token, 2);

        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);

        Auth::forgetGuards();
        $this->getJson('/api/students')->assertUnauthorized();
    }

    public function test_professors_can_only_read_students_in_their_assigned_classes(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $assignedClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $otherClass = SchoolClass::create(['name' => 'Turma B', 'year' => 2026, 'shift' => 'tarde']);
        $professor->classes()->attach($assignedClass);

        $assignedStudent = $this->createStudent($assignedClass);
        $otherStudent = $this->createStudent($otherClass);
        $token = $professor->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $assignedStudent->id);

        $this->getJson("/api/students/{$otherStudent->id}")->assertNotFound();
        $this->postJson('/api/students', [])->assertForbidden();
    }

    public function test_student_writes_follow_the_requested_role_matrix(): void
    {
        $school = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $student = $this->createStudent($schoolClass);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $school->id]);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);

        $this->withToken($coordinator->createToken('test')->plainTextToken)
            ->patchJson("/api/students/{$student->id}", ['name' => 'Nome Corrigido'])
            ->assertOk()
            ->assertJsonPath('name', 'Nome Corrigido');
        $this->postJson('/api/students', [])->assertForbidden();
        $this->deleteJson("/api/students/{$student->id}")->assertForbidden();

        Auth::forgetGuards();
        $this->withToken($secretary->createToken('test')->plainTextToken)
            ->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();
    }

    public function test_professors_can_create_and_update_attendance_only_for_assigned_classes(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $assignedClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $otherClass = SchoolClass::create(['name' => 'Turma B', 'year' => 2026, 'shift' => 'tarde']);
        $professor->classes()->attach($assignedClass);

        $student = $this->createStudent($assignedClass);
        $otherStudent = $this->createStudent($otherClass);
        $token = $professor->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/attendances', [
                'student_id' => $student->id,
                'date' => '2026-12-03',
                'status' => 'presente',
            ])
            ->assertCreated()
            ->assertJsonPath('user_id', $professor->id);

        $attendance = Attendance::firstOrFail();

        $this->putJson("/api/attendances/{$attendance->id}", ['status' => 'ausente'])
            ->assertOk()
            ->assertJsonPath('status', 'ausente');

        $this->postJson('/api/attendances', [
            'student_id' => $otherStudent->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ])->assertNotFound();
    }

    public function test_repeated_api_attendance_for_the_same_student_and_date_updates_the_existing_record(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $professor->classes()->attach($schoolClass);
        $student = $this->createStudent($schoolClass);
        $token = $professor->createToken('test')->plainTextToken;
        $payload = [
            'student_id' => $student->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ];

        $this->withToken($token)->postJson('/api/attendances', $payload)->assertCreated();
        $this->postJson('/api/attendances', [...$payload, 'status' => 'ausente'])
            ->assertOk()
            ->assertJsonPath('status', 'ausente');

        $this->assertDatabaseCount('attendances', 1);
        $this->assertTrue(Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', '2026-12-03')
            ->where('status', 'ausente')
            ->exists());
    }

    public function test_database_rejects_duplicate_attendance_for_the_same_student_and_date(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $student = $this->createStudent($schoolClass);

        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $professor->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ]);

        $this->expectException(QueryException::class);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $professor->id,
            'date' => '2026-12-03',
            'status' => 'ausente',
        ]);
    }

    public function test_api_rejects_moving_attendance_to_an_occupied_student_date(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $professor->classes()->attach($schoolClass);
        $student = $this->createStudent($schoolClass);
        $first = Attendance::create([
            'student_id' => $student->id,
            'user_id' => $professor->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $professor->id,
            'date' => '2026-12-04',
            'status' => 'presente',
        ]);

        $this->withToken($professor->createToken('test')->plainTextToken)
            ->putJson("/api/attendances/{$first->id}", ['date' => '2026-12-04'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('date');

        $this->assertDatabaseCount('attendances', 2);
    }

    public function test_alert_and_announcement_policies_enforce_the_supplied_roles(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $coordinator = User::factory()->create(['role' => 'coordenacao']);
        $director = User::factory()->create(['role' => 'direcao']);
        $announcement = Announcement::create([
            'user_id' => $coordinator->id,
            'title' => 'Aviso geral',
            'content' => 'Comunicado para toda a comunidade.',
        ]);

        $this->assertFalse(Gate::forUser($professor)->allows('viewAny', Alert::class));
        $this->assertTrue(Gate::forUser($coordinator)->allows('update', new Alert));
        $this->assertFalse(Gate::forUser($director)->allows('viewAny', Alert::class));
        $this->assertTrue(Gate::forUser($professor)->allows('create', Announcement::class));
        $this->assertTrue(Gate::forUser($coordinator)->allows('create', Announcement::class));
        $this->assertTrue(Gate::forUser($professor)->allows('confirmRead', $announcement));
    }

    public function test_accounts_requiring_password_change_cannot_issue_api_tokens(): void
    {
        $user = User::factory()->create([
            'role' => 'responsavel',
            'must_change_password' => true,
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Credenciais inválidas.']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_school_staff_api_reads_are_limited_to_their_assigned_school(): void
    {
        $schoolA = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A']);
        $schoolB = School::create(['name' => 'Escola B', 'municipality' => 'Cidade B']);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $schoolA->id]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $classA = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $schoolA->id,
        ]);
        $classB = SchoolClass::create([
            'name' => 'Turma B',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $schoolB->id,
        ]);
        $studentA = $this->createStudent($classA);
        $studentB = $this->createStudent($classB);
        $attendanceA = Attendance::create([
            'student_id' => $studentA->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ]);
        $attendanceB = Attendance::create([
            'student_id' => $studentB->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-03',
            'status' => 'ausente',
        ]);
        $token = $coordinator->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $studentA->id);
        $this->getJson("/api/students/{$studentB->id}")->assertNotFound();

        $this->getJson('/api/attendances')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $attendanceA->id);
        $this->getJson("/api/attendances/{$attendanceB->id}")->assertNotFound();
    }

    public function test_administrator_api_access_is_global_but_does_not_allow_attendance_entry(): void
    {
        $schoolA = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A']);
        $schoolB = School::create(['name' => 'Escola B', 'municipality' => 'Cidade B']);
        $classA = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $schoolA->id,
        ]);
        $classB = SchoolClass::create([
            'name' => 'Turma B',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $schoolB->id,
        ]);
        $studentA = $this->createStudent($classA);
        $studentB = $this->createStudent($classB);
        $professor = User::factory()->create(['role' => 'professor']);
        $attendanceB = Attendance::create([
            'student_id' => $studentB->id,
            'user_id' => $professor->id,
            'date' => '2026-12-03',
            'status' => 'presente',
        ]);
        $administrator = User::factory()->create(['role' => 'administrador']);
        $token = $administrator->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $studentA->id])
            ->assertJsonFragment(['id' => $studentB->id]);
        $this->getJson("/api/students/{$studentB->id}")->assertOk();
        $createdStudentId = $this->postJson('/api/students', [
            'name' => 'Novo estudante',
            'class_id' => $classB->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ])->assertCreated()->json('id');
        $this->patchJson("/api/students/{$createdStudentId}", ['name' => 'Estudante atualizado'])
            ->assertOk()
            ->assertJsonPath('name', 'Estudante atualizado');
        $this->deleteJson("/api/students/{$createdStudentId}")->assertNoContent();
        $this->getJson('/api/attendances')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/attendances/{$attendanceB->id}")->assertOk();
        $this->postJson('/api/attendances', [
            'student_id' => $studentB->id,
            'date' => '2026-12-04',
            'status' => 'presente',
        ])->assertForbidden();
    }

    public function test_scribe_documentation_is_available(): void
    {
        URL::forceRootUrl('http://127.0.0.1:8000');

        try {
            $response = $this->get('/docs');
        } finally {
            URL::forceRootUrl(null);
        }

        $response
            ->assertOk()
            ->assertSee('<html lang="pt-BR">', false)
            ->assertSee('width=device-width, initial-scale=1"', false)
            ->assertSee('127.0.0.1:8000', false)
            ->assertSee('http://127.0.0.1:8000/api/students', false)
            ->assertSee('Cria um aluno. Permitido para Secretaria e Administração.');
        $this->get('/docs.openapi')->assertOk();
        $openApiPath = storage_path('app/private/scribe/openapi.yaml');

        $this->assertFileExists($openApiPath);
        $this->assertStringContainsString('/api/students', file_get_contents($openApiPath));
        $this->assertStringContainsString('rede para Gestão e Administração', file_get_contents($openApiPath));
    }

    private function createStudent(SchoolClass $schoolClass): Student
    {
        return Student::create([
            'name' => 'Aluno Teste',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
    }
}
