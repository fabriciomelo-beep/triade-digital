<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ChatConversation;
use App\Models\Grade;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_secretary_can_find_a_student_and_replace_guardian_access_after_a_custody_change(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $otherSchool = School::create(['name' => 'Escola Norte', 'municipality' => 'Cidade']);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $otherClass = SchoolClass::create([
            'name' => 'Turma B',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $otherSchool->id,
        ]);
        $student = Student::create([
            'name' => 'Aluna Exemplo',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável anterior',
            'guardian_phone' => '11999990000',
            'guardian_email' => 'contato.anterior@example.test',
            'status' => 'ativo',
        ]);
        $otherStudent = Student::create([
            'name' => 'Aluna de Outra Escola',
            'class_id' => $otherClass->id,
            'guardian_name' => 'Outro responsável',
            'guardian_phone' => '11999990001',
            'guardian_email' => 'outro@example.test',
            'status' => 'ativo',
        ]);
        $formerGuardian = User::factory()->create([
            'name' => 'Responsável anterior',
            'email' => 'responsavel.anterior@example.test',
            'role' => 'responsavel',
        ]);
        $student->guardians()->attach($formerGuardian->id, [
            'relationship' => 'Mãe',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-01',
            'status' => 'presente',
        ]);
        Grade::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-02',
            'subject' => 'Matemática',
            'assessment' => 'Avaliação 1',
            'grade' => 8.5,
        ]);

        $this->actingAs($secretary)
            ->get(route('secretary.students.index', ['search' => 'responsavel.anterior@example.test']))
            ->assertOk()
            ->assertSee('Aluna Exemplo')
            ->assertDontSee('Aluna de Outra Escola');
        $this->get(route('secretary.students.edit', $student))
            ->assertOk()
            ->assertSee('Ao salvar, o vínculo atual do responsável será substituído');

        $this->put(route('secretary.students.update', $student), [
            'name' => 'Aluna Exemplo',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Avó da Aluna',
            'guardian_phone' => '11988880000',
            'guardian_email' => 'avo@example.test',
            'guardian_relationship' => 'Avó',
            'guardian_can_view_records' => '1',
            'guardian_can_receive_messages' => '0',
            'guardian_password' => 'SenhaInicial123',
            'student_email' => null,
            'student_password' => null,
            'status' => 'ativo',
        ])->assertRedirect(route('secretary.students.index'));

        $grandmother = User::query()->where('email', 'avo@example.test')->firstOrFail();
        $student->refresh();
        $this->assertSame('Avó da Aluna', $student->guardian_name);
        $this->assertSame('11988880000', $student->guardian_phone);
        $this->assertSame('avo@example.test', $student->guardian_email);
        $this->assertSame('responsavel', $grandmother->role);
        $this->assertTrue($grandmother->must_change_password);
        $this->assertFalse($formerGuardian->fresh()->is_active);
        $this->assertDatabaseMissing('student_guardians', [
            'student_id' => $student->id,
            'user_id' => $formerGuardian->id,
        ]);
        $this->assertDatabaseHas('student_guardians', [
            'student_id' => $student->id,
            'user_id' => $grandmother->id,
            'relationship' => 'Avó',
            'can_view_records' => true,
            'can_receive_messages' => false,
        ]);

        $this->actingAs($formerGuardian)
            ->get(route('students.report-card', $student))
            ->assertNotFound();
        $this->get(route('students.report-card.pdf', $student))
            ->assertNotFound();
        $this->actingAs($grandmother)
            ->put(route('password.update'), [
                'current_password' => 'SenhaInicial123',
                'password' => 'SenhaPessoal123',
                'password_confirmation' => 'SenhaPessoal123',
                'acknowledge_privacy' => '1',
            ])
            ->assertRedirect(route('dashboard'));
        $this->get(route('students.report-card', $student))
            ->assertOk()
            ->assertSee('Frequência')
            ->assertSee('Notas')
            ->assertSee('Matemática')
            ->assertSee('8,50')
            ->assertSee('Baixar boletim PDF');
        $pdfResponse = $this->get(route('students.report-card.pdf', $student))
            ->assertOk()
            ->assertDownload("boletim-aluno-{$student->id}.pdf");
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
        $this->actingAs($secretary)
            ->get(route('students.report-card', $student))
            ->assertOk();
        $this->get(route('secretary.students.index', ['search' => 'avo@example.test']))
            ->assertOk()
            ->assertSee('Aluna Exemplo')
            ->assertSee('avo@example.test');
    }

    public function test_secretary_can_delete_a_student_without_linked_records(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $student = Student::create([
            'name' => 'Aluno sem vínculos',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);

        $this->actingAs($secretary)
            ->delete(route('secretary.students.destroy', $student))
            ->assertRedirect(route('secretary.students.index'))
            ->assertSessionHas('status', 'Cadastro do aluno excluído permanentemente.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_with_linked_records_cannot_be_deleted(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $student = Student::create([
            'name' => 'Aluno com histórico',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-01',
            'status' => 'presente',
        ]);

        $this->actingAs($secretary)
            ->delete(route('secretary.students.destroy', $student))
            ->assertRedirect(route('secretary.students.index'))
            ->assertSessionHas('error', 'Este aluno possui dados ou acessos vinculados e não pode ser excluído. Inative o cadastro para preservar o histórico.');

        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }

    public function test_student_account_and_chat_history_prevent_deletion(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $studentWithAccount = Student::create([
            'name' => 'Aluno com acesso',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        $studentAccount = User::factory()->create(['role' => 'aluno']);
        $studentWithAccount->update(['user_id' => $studentAccount->id]);
        $studentWithConversation = Student::create([
            'name' => 'Aluno com conversa',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990001',
            'status' => 'ativo',
        ]);
        $guardian = User::factory()->create(['role' => 'responsavel']);
        $staff = User::factory()->create(['role' => 'secretaria']);
        ChatConversation::create([
            'student_id' => $studentWithConversation->id,
            'guardian_id' => $guardian->id,
            'staff_id' => $staff->id,
        ]);

        foreach ([$studentWithAccount, $studentWithConversation] as $student) {
            $this->actingAs($secretary)
                ->delete(route('secretary.students.destroy', $student))
                ->assertRedirect(route('secretary.students.index'))
                ->assertSessionHas('error');
            $this->assertDatabaseHas('students', ['id' => $student->id]);
        }
    }

    public function test_only_secretary_and_administrator_can_delete_students_in_their_scope(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $otherSchool = School::create(['name' => 'Escola Norte', 'municipality' => 'Cidade']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $student = Student::create([
            'name' => 'Aluno da escola',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $school->id]);
        $otherSecretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $otherSchool->id]);

        $this->actingAs($coordinator)
            ->delete(route('secretary.students.destroy', $student))
            ->assertForbidden();
        $this->actingAs($otherSecretary)
            ->delete(route('secretary.students.destroy', $student))
            ->assertNotFound();
        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $administrator = User::factory()->create(['role' => 'administrador']);
        $this->actingAs($administrator)
            ->delete(route('secretary.students.destroy', $student))
            ->assertRedirect(route('secretary.students.index'))
            ->assertSessionHas('status', 'Cadastro do aluno excluído permanentemente.');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
