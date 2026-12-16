<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndAttendanceWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_teacher_dashboard_shows_only_assigned_classes_and_roll_call_action(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $assignedClass = $this->createClass('Turma A');
        $otherClass = $this->createClass('Turma B');
        $teacher->classes()->attach($assignedClass);

        $this->actingAs($teacher)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Minhas turmas')
            ->assertSee('Turma A')
            ->assertDontSee('Turma B')
            ->assertSee('Fazer chamada')
            ->assertSee('Publicar aviso');
    }

    public function test_account_logout_button_has_an_accessible_name(): void
    {
        $user = User::factory()->create(['role' => 'administrador']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Sair da conta"', false);
    }

    public function test_roll_call_lists_only_active_students_and_defaults_them_to_present(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = $this->createClass('Turma A');
        $teacher->classes()->attach($schoolClass);
        $activeStudent = $this->createStudent($schoolClass, 'Ana Silva');
        $defaultPresentStudent = $this->createStudent($schoolClass, 'Bruno Santos');
        $this->createStudent($schoolClass, 'Aluno Inativo', 'inativo');
        Attendance::create([
            'student_id' => $activeStudent->id,
            'user_id' => $teacher->id,
            'date' => '2026-12-03',
            'status' => 'ausente',
        ]);

        $this->actingAs($teacher)
            ->get(route('attendance.index', ['class_id' => $schoolClass->id, 'date' => '2026-12-03']))
            ->assertOk()
            ->assertSee('Ana Silva')
            ->assertDontSee('Aluno Inativo')
            ->assertSee('aria-keyshortcuts="A"', false)
            ->assertSee('P = presente, A = ausente, J = justificada')
            ->assertSee('tabindex="0" aria-describedby="attendance-keyboard-help" aria-keyshortcuts="P A J"', false)
            ->assertSee('sem clicar')
            ->assertSee('id="present-'.$defaultPresentStudent->id.'" value="presente" checked', false)
            ->assertSee('id="absent-'.$activeStudent->id.'" value="ausente" checked', false)
            ->assertSee('data-count-present>1<', false)
            ->assertSee('data-count-absent>1<', false);
    }

    public function test_teacher_sidebar_marks_only_the_current_journal_page_as_active(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = $this->createClass('Turma A');
        $teacher->classes()->attach($schoolClass);

        $html = $this->actingAs($teacher)
            ->get(route('attendance.journal.index'))
            ->assertOk()
            ->assertDontSee('Documentação da API')
            ->getContent();
        $document = new \DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $navigation = new \DOMXPath($document);
        $rollCallLinks = $navigation->query('//nav[@aria-label="Navegação da aplicação"]/a[.//span[normalize-space()="Diário de classe"]]');
        $journalLinks = $navigation->query('//nav[@aria-label="Navegação da aplicação"]/a[.//span[normalize-space()="Conteúdos e notas"]]');

        $this->assertCount(2, $rollCallLinks);
        foreach ($rollCallLinks as $link) {
            $this->assertStringNotContainsString('active', $link->getAttribute('class'));
            $this->assertFalse($link->hasAttribute('aria-current'));
        }

        $this->assertCount(2, $journalLinks);
        foreach ($journalLinks as $link) {
            $this->assertStringContainsString('active', $link->getAttribute('class'));
            $this->assertSame('page', $link->getAttribute('aria-current'));
        }
    }

    public function test_administrator_sidebar_orders_links_by_workflow(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);

        $html = $this->actingAs($administrator)
            ->get(route('dashboard'))
            ->assertOk()
            ->getContent();
        $document = new \DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $navigation = new \DOMXPath($document);
        $links = $navigation->query('(//nav[@aria-label="Navegação da aplicação"])[1]/a/span');
        $labels = [];

        foreach ($links as $link) {
            $labels[] = trim($link->textContent);
        }

        $this->assertSame([
            'Painel inicial',
            'Alunos e responsáveis',
            'Painel de evasão',
            'Relatórios regionais',
            'Comunicados',
            'Publicar comunicado',
            'Comunicação com famílias',
            'Fórum de estudos',
            'Escolas e turmas',
            'Contas e senhas',
        ], $labels);
    }

    public function test_web_roll_call_saves_attendance_updates_same_day_and_triggers_evasion_alert(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $schoolClass = $this->createClass('Turma A');
        $teacher->classes()->attach($schoolClass);
        $student = $this->createStudent($schoolClass, 'Ana Silva');

        foreach (['2026-12-01', '2026-12-02', '2026-12-03'] as $date) {
            $this->actingAs($teacher)
                ->post(route('attendance.store'), [
                    'class_id' => $schoolClass->id,
                    'date' => $date,
                    'attendances' => [$student->id => 'ausente'],
                ])
                ->assertRedirect(route('attendance.index', ['class_id' => $schoolClass->id, 'date' => $date]));
        }

        $this->assertDatabaseCount('attendances', 3);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'status' => 'ausente',
        ]);
        $this->assertSame(
            'ausente',
            Attendance::query()->where('student_id', $student->id)->whereDate('date', '2026-12-03')->value('status'),
        );
        $this->assertDatabaseHas('alerts', [
            'student_id' => $student->id,
            'type' => 'evasao',
            'is_resolved' => false,
        ]);

        $this->post(route('attendance.store'), [
            'class_id' => $schoolClass->id,
            'date' => '2026-12-03',
            'attendances' => [$student->id => 'presente'],
        ])->assertRedirect();

        $this->assertDatabaseCount('attendances', 3);
        $this->assertSame(
            'presente',
            Attendance::query()->where('student_id', $student->id)->whereDate('date', '2026-12-03')->latest('id')->value('status'),
        );
        $this->assertDatabaseCount('alerts', 1);
    }

    public function test_teacher_cannot_open_or_save_roll_call_for_unassigned_class(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $assignedClass = $this->createClass('Turma A');
        $otherClass = $this->createClass('Turma B');
        $teacher->classes()->attach($assignedClass);
        $student = $this->createStudent($otherClass, 'Aluno de outra turma');

        $this->actingAs($teacher)
            ->get(route('attendance.index', ['class_id' => $otherClass->id]))
            ->assertNotFound();

        $this->post(route('attendance.store'), [
            'class_id' => $otherClass->id,
            'date' => '2026-12-03',
            'attendances' => [$student->id => 'presente'],
        ])->assertNotFound();
    }

    public function test_forum_persists_topics_and_replies(): void
    {
        $staff = User::factory()->create(['role' => 'direcao']);

        $this->actingAs($staff)
            ->get(route('forum.index'))
            ->assertOk()
            ->assertSee('Criar tópico')
            ->assertDontSee('Prévia visual');

        $this->post(route('forum.store'), [
            'subject' => 'matematica',
            'title' => 'Como estudar frações?',
            'body' => 'Procuro uma estratégia para revisar o conteúdo.',
        ])->assertRedirect();

        $topic = ForumTopic::firstOrFail();
        $this->post(route('forum.reply', $topic), [
            'body' => 'Comece resolvendo exemplos com denominadores iguais.',
        ])->assertRedirect();

        $this->assertDatabaseHas('forum_topics', ['title' => 'Como estudar frações?']);
        $this->assertDatabaseHas('forum_replies', ['forum_topic_id' => $topic->id]);
    }

    public function test_forum_authors_and_moderators_can_delete_topics_with_replies(): void
    {
        $author = User::factory()->create(['role' => 'aluno']);
        $otherStudent = User::factory()->create(['role' => 'aluno']);
        $moderator = User::factory()->create(['role' => 'administrador']);
        $topic = ForumTopic::create([
            'user_id' => $author->id,
            'subject' => 'organizacao',
            'title' => 'Tópico do estudante',
            'body' => 'Conteúdo de demonstração.',
        ]);
        $reply = ForumReply::create([
            'forum_topic_id' => $topic->id,
            'user_id' => $otherStudent->id,
            'body' => 'Resposta de demonstração.',
        ]);

        $this->actingAs($otherStudent)
            ->delete(route('forum.destroy', $topic))
            ->assertForbidden();
        $this->assertDatabaseHas('forum_topics', ['id' => $topic->id]);

        $this->actingAs($author)
            ->delete(route('forum.destroy', $topic))
            ->assertRedirect();
        $this->assertDatabaseMissing('forum_topics', ['id' => $topic->id]);
        $this->assertDatabaseMissing('forum_replies', ['id' => $reply->id]);

        $moderatedTopic = ForumTopic::create([
            'user_id' => $author->id,
            'subject' => 'organizacao',
            'title' => 'Tópico para moderação',
            'body' => 'Conteúdo de demonstração.',
        ]);
        $this->actingAs($moderator)
            ->delete(route('forum.destroy', $moderatedTopic))
            ->assertRedirect();
        $this->assertDatabaseMissing('forum_topics', ['id' => $moderatedTopic->id]);
    }

    public function test_secretary_cannot_access_the_study_forum(): void
    {
        $secretary = User::factory()->create(['role' => 'secretaria']);

        $this->actingAs($secretary)
            ->get(route('forum.index'))
            ->assertForbidden();
        $this->post(route('forum.store'), [])->assertForbidden();
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('forum.index'), false);
    }

    private function createClass(string $name): SchoolClass
    {
        return SchoolClass::create([
            'name' => $name,
            'year' => 2026,
            'shift' => 'manha',
        ]);
    }

    private function createStudent(SchoolClass $schoolClass, string $name, string $status = 'ativo'): Student
    {
        return Student::create([
            'name' => $name,
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '11999990000',
            'status' => $status,
        ]);
    }
}
