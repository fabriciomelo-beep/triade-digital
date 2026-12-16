<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\AlertFollowup;
use App\Models\Announcement;
use App\Models\AnnouncementRead;
use App\Models\Attendance;
use App\Models\ChatConversation;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Marco33WebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_coordinator_alert_dashboard_is_role_protected_and_notifies_through_the_portal(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $school->id]);
        $director = User::factory()->create(['role' => 'direcao', 'school_id' => $school->id]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $student = Student::create([
            'name' => 'Aluno Teste',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '(11) 99999-9999',
            'status' => 'ativo',
        ]);
        $guardian = User::factory()->create(['role' => 'responsavel']);
        $student->guardians()->attach($guardian->id, [
            'relationship' => 'responsável',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        Alert::create([
            'student_id' => $student->id,
            'type' => 'evasao',
            'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
            'is_resolved' => false,
            'first_absence_on' => today()->subDays(6)->toDateString(),
            'last_absence_on' => today()->subDays(4)->toDateString(),
        ]);

        $this->actingAs($teacher)
            ->get(route('coordinator.alerts.index'))
            ->assertForbidden();
        $this->actingAs($director)
            ->get(route('coordinator.alerts.index'))
            ->assertForbidden();

        $this->actingAs($coordinator)
            ->get(route('coordinator.alerts.index'))
            ->assertOk()
            ->assertSee('table-danger')
            ->assertSee('Notificar responsável')
            ->assertSee('6 dias corridos desde a primeira falta registrada')
            ->assertSee('Encaminhamento à assistência social')
            ->assertSee('aria-current="page"', false)
            ->assertDontSee('wa.me');

        $this->post(route('coordinator.alerts.notify', Alert::firstOrFail()))
            ->assertRedirect();
        $conversation = ChatConversation::query()->firstOrFail();
        $this->assertDatabaseHas('chat_messages', [
            'sender_id' => $coordinator->id,
            'body' => "A escola precisa conversar com a família sobre a frequência de {$student->name}. A equipe está disponível para combinar os próximos passos de busca ativa.",
        ]);
        $this->assertDatabaseHas('alert_followups', [
            'alert_id' => Alert::firstOrFail()->id,
            'action' => 'notificacao_no_portal',
        ]);

        $this->actingAs($coordinator)
            ->get(route('coordinator.alerts.index'))
            ->assertOk()
            ->assertSee('Histórico da família (1 conversa)')
            ->assertSee(route('chat.conversations.show', $conversation), false);
        $this->get(route('chat.conversations.show', $conversation))
            ->assertOk()
            ->assertSee('combinar os próximos passos de busca ativa');

        $this->post(route('coordinator.alerts.followups.store', Alert::firstOrFail()), [
            'action' => 'assistencia_social',
            'notes' => 'Encaminhamento registrado para contato externo.',
        ])->assertRedirect();
        $this->assertDatabaseHas('alert_followups', [
            'alert_id' => Alert::firstOrFail()->id,
            'action' => 'assistencia_social',
            'notes' => 'Encaminhamento registrado para contato externo.',
        ]);
        $this->get(route('coordinator.alerts.report', Alert::firstOrFail()))
            ->assertOk()
            ->assertSee('6 dias corridos desde a primeira falta registrada, até hoje.')
            ->assertSee('não transmite notificações ou relatórios a esses serviços');
    }

    public function test_coordinator_dashboard_shows_school_scoped_monthly_attendance_and_family_notifications(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $otherSchool = School::create(['name' => 'Escola Norte', 'municipality' => 'Cidade']);
        $coordinator = User::factory()->create(['role' => 'coordenacao', 'school_id' => $school->id]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $otherClass = SchoolClass::create([
            'name' => 'Turma B',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $otherSchool->id,
        ]);
        $student = Student::create([
            'name' => 'Aluno da escola',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        $otherStudent = Student::create([
            'name' => 'Aluno de outra escola',
            'class_id' => $otherClass->id,
            'guardian_name' => 'Responsável',
            'guardian_phone' => '11999990001',
            'status' => 'ativo',
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => today()->toDateString(),
            'status' => 'ausente',
        ]);
        Attendance::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'date' => today()->subDay()->toDateString(),
            'status' => 'justificada',
        ]);
        Attendance::create([
            'student_id' => $otherStudent->id,
            'user_id' => $teacher->id,
            'date' => today()->toDateString(),
            'status' => 'ausente',
        ]);

        foreach ([$student, $otherStudent] as $alertStudent) {
            $alert = Alert::create([
                'student_id' => $alertStudent->id,
                'type' => 'evasao',
                'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
                'is_resolved' => false,
            ]);
            AlertFollowup::create([
                'alert_id' => $alert->id,
                'user_id' => $coordinator->id,
                'action' => 'notificacao_no_portal',
                'notes' => 'Mensagem enviada no portal.',
                'contacted_at' => now(),
            ]);
        }

        $response = $this->actingAs($coordinator)->get(route('dashboard'))->assertOk();
        $document = new \DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $cards = new \DOMXPath($document);

        $absenceCard = $cards->query('//article[contains(@class, "stat-card")][.//p[normalize-space()="Faltas sem justificativa neste mês"]]')->item(0);
        $familyCard = $cards->query('//article[contains(@class, "stat-card")][.//p[normalize-space()="Notificações às famílias neste mês"]]')->item(0);

        $this->assertNotNull($absenceCard);
        $this->assertNotNull($familyCard);
        $this->assertSame('1', trim($cards->query('.//strong', $absenceCard)->item(0)->textContent));
        $this->assertSame('1', trim($cards->query('.//strong', $familyCard)->item(0)->textContent));
    }

    public function test_web_login_establishes_a_session_for_existing_accounts(): void
    {
        $coordinator = User::factory()->create(['role' => 'coordenacao']);

        $this->get(route('login'))->assertOk()->assertSee('E-mail');

        $this->post(route('login.store'), [
            'email' => $coordinator->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($coordinator);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_new_accounts_must_change_their_password_before_using_the_portal(): void
    {
        $family = User::factory()->create([
            'role' => 'responsavel',
            'must_change_password' => true,
        ]);

        $this->actingAs($family)
            ->get(route('dashboard'))
            ->assertRedirect(route('password.edit'));

        $this->get(route('privacy'))->assertOk();
        $this->get(route('terms'))->assertOk();

        $this->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'UmaSenhaSegura123',
            'password_confirmation' => 'UmaSenhaSegura123',
            'acknowledge_privacy' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertFalse($family->fresh()->must_change_password);
        $this->assertNotNull($family->fresh()->privacy_notice_acknowledged_at);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_staff_can_publish_and_idempotently_confirm_announcement_reads(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $director = User::factory()->create(['role' => 'direcao', 'school_id' => $school->id]);
        $secretary = User::factory()->create(['role' => 'secretaria', 'school_id' => $school->id]);
        $teacher = User::factory()->create(['role' => 'professor']);

        $this->actingAs($director)
            ->get(route('announcements.create'))
            ->assertOk()
            ->assertSee('Publicar comunicado')
            ->assertSee('aria-current="page"', false);

        $this->actingAs($secretary)
            ->get(route('announcements.create'))
            ->assertOk()
            ->assertSee('Secretaria, Coordenação, Direção e Administração');

        $this->actingAs($director)
            ->post(route('announcements.store'), [
                'title' => 'Reunião de responsáveis',
                'content' => 'A reunião será realizada na sexta-feira.',
                'target_class_id' => null,
            ])
            ->assertRedirect(route('announcements.index'));

        $announcement = Announcement::firstOrFail();

        $this->actingAs($teacher)
            ->post(route('announcements.confirm-read', $announcement))
            ->assertRedirect();
        $this->post(route('announcements.confirm-read', $announcement))->assertRedirect();

        $this->assertDatabaseCount('announcement_reads', 1);
        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Leitura confirmada');
    }

    public function test_director_sees_live_read_percentage_for_active_authorized_guardians_only(): void
    {
        $school = School::create(['name' => 'Escola Central', 'municipality' => 'Cidade']);
        $otherSchool = School::create(['name' => 'Escola Norte', 'municipality' => 'Cidade']);
        $director = User::factory()->create(['role' => 'direcao', 'school_id' => $school->id]);
        $otherDirector = User::factory()->create(['role' => 'direcao', 'school_id' => $otherSchool->id]);
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = SchoolClass::create([
            'name' => 'Turma A',
            'year' => 2026,
            'shift' => 'manha',
            'school_id' => $school->id,
        ]);
        $teacher->classes()->attach($schoolClass);
        $student = Student::create([
            'name' => 'Aluno Teste',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável cadastrado',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        $guardianWhoRead = User::factory()->create(['role' => 'responsavel']);
        $guardianWhoHasNotRead = User::factory()->create(['role' => 'responsavel']);
        $guardianWithoutPermission = User::factory()->create(['role' => 'responsavel']);
        $inactiveGuardian = User::factory()->create(['role' => 'responsavel', 'is_active' => false]);

        foreach ([$guardianWhoRead, $guardianWhoHasNotRead, $guardianWithoutPermission, $inactiveGuardian] as $guardian) {
            $student->guardians()->attach($guardian->id, [
                'relationship' => 'responsável',
                'can_view_records' => true,
                'can_receive_messages' => $guardian->id !== $guardianWithoutPermission->id,
            ]);
        }

        $announcement = Announcement::create([
            'user_id' => $director->id,
            'title' => 'Assembleia do Orçamento Participativo',
            'content' => 'A assembleia será realizada na sexta-feira.',
            'target_class_id' => $schoolClass->id,
        ]);

        $this->actingAs($guardianWhoRead)
            ->post(route('announcements.confirm-read', $announcement))
            ->assertRedirect();
        $this->actingAs($director)
            ->post(route('announcements.confirm-read', $announcement))
            ->assertRedirect();
        $this->actingAs($teacher)
            ->post(route('announcements.confirm-read', $announcement))
            ->assertRedirect();

        $this->get(route('announcements.engagement', $announcement))->assertForbidden();
        $this->actingAs($director);
        $this->get(route('announcements.engagement', $announcement))
            ->assertOk()
            ->assertExactJson(['recipients' => 2, 'reads' => 1, 'percentage' => 50.0]);
        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Responsáveis que confirmaram a leitura: 1 de 2')
            ->assertSee('50,0%')
            ->assertSee('não registra presença na reunião')
            ->assertSee('Atualização automática a cada 30 segundos.');

        $this->actingAs($otherDirector)
            ->get(route('announcements.engagement', $announcement))
            ->assertForbidden();
        $this->actingAs($guardianWhoHasNotRead)
            ->get(route('announcements.engagement', $announcement))
            ->assertForbidden();
        $this->post(route('announcements.confirm-read', $announcement))->assertRedirect();
        $this->actingAs($director);
        $this->get(route('announcements.engagement', $announcement))
            ->assertOk()
            ->assertExactJson(['recipients' => 2, 'reads' => 2, 'percentage' => 100.0]);

        $this->assertSame(4, AnnouncementRead::query()->where('announcement_id', $announcement->id)->count());

        $studentWithoutGuardian = Student::create([
            'name' => 'Aluno sem responsável vinculado',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável cadastrado',
            'guardian_phone' => '11999990001',
            'status' => 'ativo',
        ]);
        $announcementWithoutGuardian = Announcement::create([
            'user_id' => $director->id,
            'title' => 'Comunicado individual',
            'content' => 'Aviso para acompanhamento.',
            'target_student_id' => $studentWithoutGuardian->id,
        ]);

        $this->actingAs($director)
            ->get(route('announcements.engagement', $announcementWithoutGuardian))
            ->assertOk()
            ->assertExactJson(['recipients' => 0, 'reads' => 0, 'percentage' => null]);
        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Nenhum responsável ativo e autorizado no público deste comunicado.');
    }

    public function test_teacher_can_publish_only_to_an_assigned_class(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $assignedClass = SchoolClass::create(['name' => 'Turma vinculada', 'year' => 2026, 'shift' => 'manha']);
        $otherClass = SchoolClass::create(['name' => 'Outra turma', 'year' => 2026, 'shift' => 'tarde']);
        $assignedStudent = Student::create([
            'name' => 'Estudante da turma vinculada',
            'class_id' => $assignedClass->id,
            'guardian_name' => 'Responsável da turma',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
        $assignedGuardian = User::factory()->create(['role' => 'responsavel']);
        $assignedStudent->guardians()->attach($assignedGuardian->id, [
            'relationship' => 'responsável',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        $otherStudent = Student::create([
            'name' => 'Estudante de outra turma',
            'class_id' => $otherClass->id,
            'guardian_name' => 'Outro responsável',
            'guardian_phone' => '11999990001',
            'status' => 'ativo',
        ]);
        $otherGuardian = User::factory()->create(['role' => 'responsavel']);
        $otherStudent->guardians()->attach($otherGuardian->id, [
            'relationship' => 'responsável',
            'can_view_records' => true,
            'can_receive_messages' => true,
        ]);
        $teacher->classes()->attach($assignedClass);

        $this->actingAs($teacher)
            ->get(route('announcements.create'))
            ->assertOk()
            ->assertSee('Avise sua turma')
            ->assertSee('Turma vinculada')
            ->assertDontSee('Outra turma');

        $this->post(route('announcements.store'), [
            'title' => 'Trazer tênis',
            'content' => 'Tragam tênis para a próxima aula.',
            'target_class_id' => $assignedClass->id,
        ])->assertRedirect(route('announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'user_id' => $teacher->id,
            'title' => 'Trazer tênis',
            'target_class_id' => $assignedClass->id,
        ]);

        $this->actingAs($assignedGuardian)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Trazer tênis');

        $this->actingAs($otherGuardian)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Trazer tênis');

        $this->post(route('announcements.store'), [
            'title' => 'Aviso indevido',
            'content' => 'Este aviso é para outra turma.',
            'target_class_id' => $otherClass->id,
        ])->assertForbidden();
    }

    public function test_staff_without_a_school_assignment_get_guidance_instead_of_publish_links(): void
    {
        $coordinator = User::factory()->create(['role' => 'coordenacao']);

        $this->actingAs($coordinator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Solicite à Gestão o vínculo para publicar comunicados.')
            ->assertDontSee('Novo comunicado');

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Publicar comunicado');

        $this->get(route('announcements.create'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('school');

        $this->post(route('announcements.store'), [])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('school');
    }

    public function test_announcement_read_receipt_cascades_and_staff_only_routes_require_login(): void
    {
        $this->get(route('announcements.index'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'gestao']);
        $announcement = Announcement::create([
            'user_id' => $user->id,
            'title' => 'Aviso',
            'content' => 'Conteúdo',
        ]);

        $this->actingAs($user)
            ->post(route('announcements.confirm-read', $announcement))
            ->assertRedirect();
        $this->assertDatabaseCount('announcement_reads', 1);

        $announcement->delete();
        $this->assertDatabaseCount('announcement_reads', 0);
    }
}
