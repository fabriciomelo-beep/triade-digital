<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\ChatSchedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_schedule_activation_checkbox_has_a_day_specific_accessible_name(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);

        $this->actingAs($teacher)
            ->get(route('chat.index'))
            ->assertOk()
            ->assertSee('>Ativar</label>', false)
            ->assertSee('aria-label="Ativar Segunda"', false)
            ->assertSee('aria-label="Ativar Quarta"', false);
    }

    public function test_parent_messages_are_blocked_at_the_exact_end_of_the_teacher_schedule(): void
    {
        $teacher = User::factory()->create(['role' => 'professor']);
        $guardian = User::factory()->create(['role' => 'responsavel']);
        $schoolClass = SchoolClass::create(['name' => 'Turma A', 'year' => 2026, 'shift' => 'manha']);
        $teacher->classes()->attach($schoolClass);
        $student = Student::create([
            'name' => 'Ana Silva',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Teste',
            'guardian_phone' => '11999990000',
            'status' => 'ativo',
        ]);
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
        ChatSchedule::create([
            'user_id' => $teacher->id,
            'weekday' => 1,
            'starts_at' => '14:00:00',
            'ends_at' => '15:00:00',
            'is_active' => true,
        ]);

        $this->actingAs($guardian);

        Carbon::setTestNow(Carbon::parse('2026-12-07 14:00:00', 'America/Sao_Paulo'));
        $this->post(route('chat.messages.store', $conversation), ['body' => 'Mensagem no início'])
            ->assertRedirect();

        Carbon::setTestNow(Carbon::parse('2026-12-07 14:59:59', 'America/Sao_Paulo'));
        $this->post(route('chat.messages.store', $conversation), ['body' => 'Mensagem antes do fim'])
            ->assertRedirect();

        Carbon::setTestNow(Carbon::parse('2026-12-07 15:00:00', 'America/Sao_Paulo'));
        $this->post(route('chat.messages.store', $conversation))
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('chat_messages', 2);
    }
}
