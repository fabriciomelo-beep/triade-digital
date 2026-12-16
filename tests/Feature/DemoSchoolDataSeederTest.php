<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\AdministratorSeeder;
use Database\Seeders\DemoSchoolDataSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DemoSchoolDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_school_data_is_scoped_and_idempotent(): void
    {
        $this->seed([UserSeeder::class, AdministratorSeeder::class]);

        $seeder = new DemoSchoolDataSeeder;
        $seeder->run();
        $school = School::query()->where('email', 'demo.escola@triadedigital.local')->firstOrFail();
        $teacher = User::query()->where('email', 'professor@triadedigital.local')->firstOrFail();

        $this->assertDatabaseCount('schools', 3);
        $this->assertDatabaseCount('classes', 3);
        $this->assertDatabaseCount('students', 3);
        $this->assertDatabaseCount('attendances', 9);
        $this->assertDatabaseCount('alerts', 1);
        $this->assertDatabaseCount('grades', 3);
        $this->assertDatabaseCount('class_contents', 3);
        $this->assertDatabaseCount('student_guardians', 3);
        $this->assertDatabaseCount('student_occurrences', 3);
        $this->assertDatabaseCount('chat_schedules', 15);
        $this->assertDatabaseCount('chat_conversations', 3);
        $this->assertDatabaseCount('chat_messages', 6);
        $this->assertDatabaseCount('announcement_reads', 6);
        $this->assertDatabaseCount('announcements', 3);
        $this->assertDatabaseCount('alert_followups', 1);
        $this->assertDatabaseCount('forum_topics', 1);
        $this->assertDatabaseCount('forum_replies', 3);

        foreach ([
            'professor@triadedigital.local',
            'coordenacao@triadedigital.local',
            'direcao@triadedigital.local',
            'secretaria@triadedigital.local',
        ] as $email) {
            $this->assertSame(
                (int) $school->id,
                (int) User::query()->where('email', $email)->firstOrFail()->school_id,
            );
        }

        $this->assertDatabaseHas('users', [
            'email' => 'fernanda.oliveira@triadedigital.local',
            'role' => 'professor',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'mariana.martins@triadedigital.local',
            'role' => 'responsavel',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'ana.martins@triadedigital.local',
            'role' => 'aluno',
        ]);
        $this->assertDatabaseHas('students', [
            'name' => 'Ana Clara Martins',
            'guardian_email' => 'mariana.martins@triadedigital.local',
        ]);

        $this->assertTrue($teacher->classes()->whereKey(SchoolClass::query()->value('id'))->exists());
        $this->assertNull(User::query()->where('email', 'admin@triadedigital.local')->firstOrFail()->school_id);
        $this->assertNull(User::query()->where('email', 'gestao@triadedigital.local')->firstOrFail()->school_id);

        $seeder->run();

        $this->assertDatabaseCount('schools', 3);
        $this->assertDatabaseCount('classes', 3);
        $this->assertDatabaseCount('students', 3);
        $this->assertDatabaseCount('attendances', 9);
        $this->assertDatabaseCount('alerts', 1);
        $this->assertDatabaseCount('grades', 3);
        $this->assertDatabaseCount('class_contents', 3);
        $this->assertDatabaseCount('student_guardians', 3);
        $this->assertDatabaseCount('student_occurrences', 3);
        $this->assertDatabaseCount('chat_schedules', 15);
        $this->assertDatabaseCount('chat_conversations', 3);
        $this->assertDatabaseCount('chat_messages', 6);
        $this->assertDatabaseCount('announcement_reads', 6);
        $this->assertDatabaseCount('announcements', 3);
        $this->assertDatabaseCount('alert_followups', 1);
        $this->assertDatabaseCount('forum_topics', 1);
        $this->assertDatabaseCount('forum_replies', 3);
    }

    public function test_demo_school_data_seeder_cannot_run_in_production(): void
    {
        $this->app->instance('env', 'production');

        try {
            (new DemoSchoolDataSeeder)->run();
            $this->fail('O seeder escolar de demonstração não deve executar em produção.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Os dados escolares de demonstração só podem ser criados em ambiente local ou de testes.',
                $exception->getMessage(),
            );
        } finally {
            $this->app->instance('env', 'testing');
        }
    }
}
