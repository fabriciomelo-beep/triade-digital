<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\AlertFollowup;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Grade;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentOccurrence;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SchoolDataScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_coordinators_only_see_alerts_and_records_from_their_assigned_school(): void
    {
        $schoolA = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A']);
        $schoolB = School::create(['name' => 'Escola B', 'municipality' => 'Cidade B']);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $schoolA->id]);
        $unassignedCoordinator = User::factory()->create(['role' => 'coordenacao']);
        $classA = $this->createClass($schoolA, 'Turma A');
        $classB = $this->createClass($schoolB, 'Turma B');
        $studentA = $this->createStudent($classA, 'Estudante A');
        $studentB = $this->createStudent($classB, 'Estudante B');
        $alertA = $this->createAlert($studentA);
        $alertB = $this->createAlert($studentB);

        $this->actingAs($coordinator)
            ->get(route('coordinator.alerts.index'))
            ->assertOk()
            ->assertSee('Estudante A')
            ->assertDontSee('Estudante B');
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Estudante A')
            ->assertDontSee('Estudante B');

        $this->get(route('coordinator.alerts.report', $alertB))->assertNotFound();
        $this->get(route('students.report-card', $studentB))->assertNotFound();
        $this->get(route('students.report-card.pdf', $studentB))->assertNotFound();

        $this->actingAs($unassignedCoordinator)
            ->get(route('coordinator.alerts.index'))
            ->assertOk()
            ->assertDontSee('Estudante A')
            ->assertDontSee('Estudante B');
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Estudante A')
            ->assertDontSee('Estudante B');

        $this->assertDatabaseHas('alerts', ['id' => $alertA->id]);
    }

    public function test_management_can_create_a_school_and_assign_a_teacher_to_its_class(): void
    {
        $management = User::factory()->create(['role' => 'gestao']);
        $teacher = User::factory()->create(['role' => 'professor']);
        $legacyTeacher = User::factory()->create(['role' => 'professor']);
        $legacyClass = $this->createClass(null, 'Turma legada');
        $legacyClass->teachers()->attach($legacyTeacher);
        $legacyStudent = $this->createStudent($legacyClass, 'Estudante legado');

        $this->actingAs($management)
            ->post(route('schools.store'), [
                'name' => 'Escola Municipal',
                'municipality' => 'Cidade',
                'region' => 'Região Norte',
            ])
            ->assertRedirect();

        $school = School::firstOrFail();
        $this->assertSame($school->id, $management->fresh()->school_id);

        $this->post(route('schools.classes.assign'), [
            'class_id' => $legacyClass->id,
            'school_id' => $school->id,
        ])->assertRedirect();
        $this->assertSame($school->id, $legacyClass->fresh()->school_id);
        $this->assertSame($school->id, $legacyTeacher->fresh()->school_id);
        $this->assertSame($school->id, $legacyStudent->fresh()->schoolClass->school_id);

        $this->post(route('schools.classes.store'), [
            'name' => 'Turma 1A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
            'teacher_id' => $teacher->id,
        ])->assertRedirect();

        $schoolClass = SchoolClass::query()->where('name', 'Turma 1A')->firstOrFail();
        $this->assertSame($school->id, $schoolClass->school_id);
        $this->assertTrue($schoolClass->teachers()->whereKey($teacher->id)->exists());
        $this->assertSame($school->id, $teacher->fresh()->school_id);
    }

    public function test_administrator_can_manage_records_across_schools_without_being_assigned_to_one(): void
    {
        $schoolA = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A', 'region' => 'Norte']);
        $schoolB = School::create(['name' => 'Escola B', 'municipality' => 'Cidade B', 'region' => 'Sul']);
        $administrator = User::factory()->create(['role' => 'administrador']);
        $classA = $this->createClass($schoolA, 'Turma A');
        $classB = $this->createClass($schoolB, 'Turma B');
        $studentA = $this->createStudent($classA, 'Estudante A');
        $studentB = $this->createStudent($classB, 'Estudante B');
        $alertB = $this->createAlert($studentB);
        $teacher = User::factory()->create(['role' => 'professor']);

        $this->actingAs($administrator)
            ->get(route('schools.index'))
            ->assertOk()
            ->assertSee('Escola A')
            ->assertSee('Escola B')
            ->assertSee('Cadastrar escola')
            ->assertSee('Escolas cadastradas')
            ->assertSee('Excluir');
        $this->get(route('secretary.students.index'))
            ->assertOk()
            ->assertSee('Estudante A')
            ->assertSee('Estudante B');
        $this->get(route('coordinator.alerts.index'))
            ->assertOk()
            ->assertSee('Estudante B');
        $this->get(route('coordinator.alerts.report', $alertB))->assertOk();
        $this->get(route('students.report-card', $studentB))->assertOk();
        $this->get(route('reports.regional'))->assertOk();

        $this->post(route('schools.classes.store'), [
            'name' => 'Turma administrativa',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $schoolB->id,
            'teacher_id' => $teacher->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('classes', [
            'name' => 'Turma administrativa',
            'school_id' => $schoolB->id,
        ]);
        $this->assertSame($schoolB->id, $teacher->fresh()->school_id);

        $this->post(route('schools.store'), [
            'name' => 'Escola C',
            'municipality' => 'Cidade C',
            'region' => 'Leste',
        ])->assertRedirect();
        $this->assertNull($administrator->fresh()->school_id);

        $this->post(route('coordinator.alerts.followups.store', $alertB), [
            'action' => 'telefonema',
            'notes' => 'Contato realizado pela administração.',
        ])->assertRedirect();
        $this->assertDatabaseHas('alert_followups', [
            'alert_id' => $alertB->id,
            'user_id' => $administrator->id,
        ]);

        $this->post(route('announcements.store'), [
            'title' => 'Aviso da rede',
            'content' => 'Comunicado publicado pela administração.',
            'target_school_id' => $schoolB->id,
        ])->assertRedirect(route('announcements.index'));
        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Aviso da rede');

        $this->assertDatabaseHas('students', ['id' => $studentA->id]);
    }

    public function test_administrator_can_delete_a_class_and_all_linked_student_data(): void
    {
        $school = School::create(['name' => 'Escola de teste', 'municipality' => 'Cidade']);
        $administrator = User::factory()->create(['role' => 'administrador']);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $teacher = User::factory()->create(['role' => 'professor', 'school_id' => $school->id]);
        $schoolClass = $this->createClass($school, 'Turma a excluir');
        $schoolClass->teachers()->attach($teacher);
        $student = $this->createStudent($schoolClass, 'Aluno a excluir');
        $studentAccount = User::factory()->create(['role' => 'aluno', 'school_id' => $school->id]);
        $student->update(['user_id' => $studentAccount->id]);
        $guardian = User::factory()->create(['role' => 'responsavel', 'school_id' => $school->id]);
        $student->guardians()->attach($guardian->id, [
            'relationship' => 'Responsável',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-01',
            'status' => 'presente',
        ]);
        $alert = $this->createAlert($student);
        AlertFollowup::create([
            'alert_id' => $alert->id,
            'user_id' => $administrator->id,
            'action' => 'telefonema',
            'notes' => 'Acompanhamento que será removido.',
        ]);
        Grade::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-02',
            'subject' => 'Matemática',
            'assessment' => 'Prova',
            'grade' => 8,
        ]);
        StudentOccurrence::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-03',
            'type' => 'registro',
            'description' => 'Ocorrência que será removida.',
        ]);
        $conversation = ChatConversation::create([
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'staff_id' => $teacher->id,
        ]);
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $guardian->id,
            'body' => 'Mensagem que será removida.',
        ]);
        $classAnnouncement = Announcement::create([
            'user_id' => $administrator->id,
            'title' => 'Aviso da turma',
            'content' => 'Comunicado direcionado que será removido.',
            'target_class_id' => $schoolClass->id,
        ]);
        $studentAnnouncement = Announcement::create([
            'user_id' => $studentAccount->id,
            'title' => 'Aviso do estudante',
            'content' => 'Conteúdo publicado pela conta do estudante.',
        ]);
        $studentAccount->createToken('student-test');
        $studentTokenId = $studentAccount->tokens()->value('id');
        DB::table('password_reset_tokens')->insert([
            'email' => $studentAccount->email,
            'token' => 'hashed-test-token',
            'created_at' => now(),
        ]);

        $this->actingAs($secretary)
            ->delete(route('schools.classes.destroy', $schoolClass))
            ->assertForbidden();

        $this->actingAs($administrator)
            ->delete(route('schools.classes.destroy', $schoolClass))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('classes', ['id' => $schoolClass->id]);
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('users', ['id' => $studentAccount->id]);
        $this->assertDatabaseMissing('users', ['id' => $guardian->id]);
        $this->assertDatabaseMissing('attendances', ['student_id' => $student->id]);
        $this->assertDatabaseMissing('alerts', ['id' => $alert->id]);
        $this->assertDatabaseMissing('alert_followups', ['alert_id' => $alert->id]);
        $this->assertDatabaseMissing('grades', ['student_id' => $student->id]);
        $this->assertDatabaseMissing('student_occurrences', ['student_id' => $student->id]);
        $this->assertDatabaseMissing('chat_conversations', ['id' => $conversation->id]);
        $this->assertDatabaseMissing('chat_messages', ['conversation_id' => $conversation->id]);
        $this->assertDatabaseMissing('announcements', ['id' => $classAnnouncement->id]);
        $this->assertDatabaseMissing('announcements', ['id' => $studentAnnouncement->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $studentTokenId]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $studentAccount->email]);
        $this->assertDatabaseMissing('class_user', ['class_id' => $schoolClass->id, 'user_id' => $teacher->id]);
    }

    public function test_management_can_delete_a_school_without_touching_other_schools(): void
    {
        $schoolToDelete = School::create(['name' => 'Escola removida', 'municipality' => 'Cidade A']);
        $otherSchool = School::create(['name' => 'Escola preservada', 'municipality' => 'Cidade B']);
        $management = User::factory()->create(['role' => 'gestao']);
        $schoolStaff = User::factory()->create(['role' => 'secretaria', 'school_id' => $schoolToDelete->id]);
        $classA = $this->createClass($schoolToDelete, 'Turma A');
        $classB = $this->createClass($schoolToDelete, 'Turma B');
        $otherClass = $this->createClass($otherSchool, 'Turma preservada');
        $studentA = $this->createStudent($classA, 'Aluno da turma A');
        $studentB = $this->createStudent($classB, 'Aluno da turma B');
        $otherStudent = $this->createStudent($otherClass, 'Aluno preservado');
        $sharedGuardian = User::factory()->create([
            'role' => 'responsavel',
            'school_id' => $schoolToDelete->id,
            'is_active' => true,
        ]);
        foreach ([$studentA, $studentB, $otherStudent] as $student) {
            $student->guardians()->attach($sharedGuardian->id, [
                'relationship' => 'Responsável',
                'can_view_records' => true,
                'can_receive_messages' => true,
            ]);
        }
        $schoolAnnouncement = Announcement::create([
            'user_id' => $management->id,
            'title' => 'Aviso da escola removida',
            'content' => 'Comunicado direcionado à escola.',
            'target_school_id' => $schoolToDelete->id,
        ]);
        $classAnnouncement = Announcement::create([
            'user_id' => $management->id,
            'title' => 'Aviso da turma removida',
            'content' => 'Comunicado direcionado à turma.',
            'target_class_id' => $classA->id,
        ]);
        $otherAnnouncement = Announcement::create([
            'user_id' => $management->id,
            'title' => 'Aviso da escola preservada',
            'content' => 'Comunicado que deve continuar.',
            'target_school_id' => $otherSchool->id,
        ]);

        $this->actingAs($management)
            ->delete(route('schools.destroy', $schoolToDelete))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('schools', ['id' => $schoolToDelete->id]);
        $this->assertDatabaseMissing('classes', ['id' => $classA->id]);
        $this->assertDatabaseMissing('classes', ['id' => $classB->id]);
        $this->assertDatabaseMissing('students', ['id' => $studentA->id]);
        $this->assertDatabaseMissing('students', ['id' => $studentB->id]);
        $this->assertDatabaseHas('schools', ['id' => $otherSchool->id]);
        $this->assertDatabaseHas('classes', ['id' => $otherClass->id]);
        $this->assertDatabaseHas('students', ['id' => $otherStudent->id]);
        $this->assertDatabaseHas('users', ['id' => $schoolStaff->id, 'school_id' => null]);
        $this->assertDatabaseHas('users', ['id' => $sharedGuardian->id, 'is_active' => true]);
        $this->assertDatabaseHas('student_guardians', [
            'student_id' => $otherStudent->id,
            'user_id' => $sharedGuardian->id,
        ]);
        $this->assertDatabaseMissing('announcements', ['id' => $schoolAnnouncement->id]);
        $this->assertDatabaseMissing('announcements', ['id' => $classAnnouncement->id]);
        $this->assertDatabaseHas('announcements', ['id' => $otherAnnouncement->id]);
    }

    public function test_school_announcements_are_scoped_even_when_the_school_has_no_classes(): void
    {
        $schoolA = School::create(['name' => 'Escola A', 'municipality' => 'Cidade A']);
        $schoolB = School::create(['name' => 'Escola B', 'municipality' => 'Cidade B']);
        $schoolWithoutClasses = School::create(['name' => 'Escola C', 'municipality' => 'Cidade C']);
        $coordinatorA = User::factory()->create(['role' => 'coordenacao', 'school_id' => $schoolA->id]);
        $coordinatorC = User::factory()->create(['role' => 'coordenacao', 'school_id' => $schoolWithoutClasses->id]);
        $unassignedCoordinator = User::factory()->create(['role' => 'coordenacao']);
        $publisher = User::factory()->create(['role' => 'gestao']);

        foreach ([
            ['title' => 'Aviso Escola A', 'target_school_id' => $schoolA->id],
            ['title' => 'Aviso Escola B', 'target_school_id' => $schoolB->id],
            ['title' => 'Aviso Escola C', 'target_school_id' => $schoolWithoutClasses->id],
            ['title' => 'Aviso geral', 'target_school_id' => null],
        ] as $announcement) {
            Announcement::create($announcement + [
                'user_id' => $publisher->id,
                'content' => 'Comunicado de teste.',
            ]);
        }

        $this->actingAs($coordinatorA)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Aviso Escola A')
            ->assertSee('Aviso geral')
            ->assertDontSee('Aviso Escola B')
            ->assertDontSee('Aviso Escola C');

        $this->actingAs($coordinatorC)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Aviso Escola C')
            ->assertDontSee('Aviso Escola A')
            ->assertDontSee('Aviso Escola B');

        $this->actingAs($unassignedCoordinator)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Aviso geral')
            ->assertDontSee('Aviso Escola A')
            ->assertDontSee('Aviso Escola B')
            ->assertDontSee('Aviso Escola C');
    }

    public function test_revoked_family_message_permission_hides_existing_chat_history(): void
    {
        $guardian = User::factory()->create(['role' => 'responsavel']);
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = $this->createClass(null, 'Turma de teste');
        $teacher->classes()->attach($schoolClass);
        $student = $this->createStudent($schoolClass, 'Estudante vinculado');
        $student->guardians()->attach($guardian->id, [
            'relationship' => 'responsável',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        $conversation = ChatConversation::create([
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'staff_id' => $teacher->id,
        ]);
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $teacher->id,
            'body' => 'Mensagem privada da escola.',
        ]);

        $this->actingAs($guardian)
            ->get(route('chat.conversations.show', $conversation))
            ->assertOk()
            ->assertSee('Mensagem privada da escola.');

        $student->guardians()->updateExistingPivot($guardian->id, ['can_receive_messages' => false]);

        $this->get(route('chat.index'))->assertOk()->assertDontSee('Estudante vinculado');
        $this->get(route('chat.conversations.show', $conversation))->assertNotFound();
        $this->post(route('chat.messages.store', $conversation), ['body' => 'Ainda consigo enviar?'])
            ->assertNotFound();
    }

    private function createClass(?School $school, string $name): SchoolClass
    {
        return SchoolClass::create([
            'name' => $name,
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school?->id,
        ]);
    }

    private function createStudent(SchoolClass $schoolClass, string $name): Student
    {
        return Student::create([
            'name' => $name,
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável de teste',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
    }

    private function createAlert(Student $student): Alert
    {
        return Alert::create([
            'student_id' => $student->id,
            'type' => 'evasao',
            'description' => 'Três faltas consecutivas.',
            'is_resolved' => false,
        ]);
    }
}
