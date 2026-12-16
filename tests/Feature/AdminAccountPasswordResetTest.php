<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAccountPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['session.driver' => 'database']);
    }

    public function test_administrator_can_issue_a_one_time_password_for_another_account(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        $guardian = User::factory()->create([
            'role' => 'responsavel',
            'password' => 'SenhaAntigaSegura123',
            'must_change_password' => false,
        ]);
        $oldPasswordHash = $guardian->password;
        $oldRememberToken = $guardian->remember_token;
        [$tokenId] = explode('|', $guardian->createToken('family-app')->plainTextToken, 2);
        $guardianSessionId = (string) Str::uuid();
        $administratorSessionId = (string) Str::uuid();

        DB::table('sessions')->insert([
            [
                'id' => $guardianSessionId,
                'user_id' => $guardian->id,
                'payload' => '',
                'last_activity' => time(),
            ],
            [
                'id' => $administratorSessionId,
                'user_id' => $administrator->id,
                'payload' => '',
                'last_activity' => time(),
            ],
        ]);

        $response = $this->actingAs($administrator)
            ->post(route('admin.accounts.password.reset', $guardian))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee($guardian->email)
            ->assertSee('A pessoa deverá usar esta senha para entrar e trocá-la antes de acessar o portal.');

        preg_match('/id="temporary-password"[^>]*value="([^"]+)"/', $response->getContent(), $matches);
        $this->assertArrayHasKey(1, $matches);

        $temporaryPassword = html_entity_decode($matches[1], ENT_QUOTES);
        $guardian = $guardian->fresh();

        $this->assertNotSame($oldPasswordHash, $guardian->password);
        $this->assertNotSame($oldRememberToken, $guardian->remember_token);
        $this->assertTrue(Hash::check($temporaryPassword, $guardian->password));
        $this->assertTrue($guardian->must_change_password);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
        $this->assertDatabaseMissing('sessions', ['id' => $guardianSessionId]);
        $this->assertDatabaseHas('sessions', ['id' => $administratorSessionId]);

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'email' => $guardian->email,
            'password' => $temporaryPassword,
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($guardian);
        $this->get(route('dashboard'))->assertRedirect(route('password.edit'));
    }

    public function test_administrator_can_search_accounts_but_cannot_reset_own_password(): void
    {
        $administrator = User::factory()->create([
            'role' => 'administrador',
            'name' => 'Administradora Geral',
            'email' => 'admin@example.test',
        ]);
        $guardian = User::factory()->create([
            'role' => 'responsavel',
            'name' => 'Responsável Encontrado',
            'email' => 'family@example.test',
        ]);
        $student = User::factory()->create([
            'role' => 'aluno',
            'name' => 'Estudante Encontrado',
            'email' => 'student@example.test',
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.accounts.index', ['q' => 'student@example.test']))
            ->assertOk()
            ->assertSee('Contas e senhas')
            ->assertSee('Estudante Encontrado')
            ->assertDontSee(route('admin.accounts.password.reset', $administrator), false)
            ->assertSee(route('admin.accounts.password.reset', $student), false)
            ->assertDontSee($guardian->email)
            ->assertDontSee(route('admin.accounts.password.reset', $guardian), false);

        $this->post(route('admin.accounts.password.reset', $administrator))
            ->assertForbidden();

        $this->assertFalse($administrator->fresh()->must_change_password);
    }

    public function test_administrator_sees_student_and_guardian_accounts_together_with_their_relationship(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        User::factory()->create([
            'role' => 'professor',
            'name' => 'Equipe Escolar Exemplo',
        ]);
        $studentAccount = User::factory()->create([
            'role' => 'aluno',
            'name' => 'Estudante Exemplo',
        ]);
        $guardianAccount = User::factory()->create([
            'role' => 'responsavel',
            'name' => 'Responsável Exemplo',
        ]);
        $school = School::create([
            'name' => 'Escola de Teste',
            'municipality' => 'Campinas',
            'region' => 'SP',
            'address' => 'Rua de Teste, 10',
            'email' => 'escola@example.test',
        ]);
        $schoolClass = SchoolClass::create([
            'name' => '6º ano A',
            'year' => 2026,
            'shift' => 'Manhã',
            'school_id' => $school->id,
        ]);
        $studentProfile = Student::create([
            'name' => 'Estudante Exemplo',
            'class_id' => $schoolClass->id,
            'guardian_name' => 'Responsável Exemplo',
            'guardian_phone' => '11999999999',
            'guardian_email' => $guardianAccount->email,
            'status' => 'ativo',
            'user_id' => $studentAccount->id,
        ]);
        $studentProfile->guardians()->attach($guardianAccount->id, [
            'relationship' => 'Mãe',
        ]);

        $content = $this->actingAs($administrator)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee('Equipe escolar')
            ->assertSee('Alunos e responsáveis')
            ->assertSee('Responsável: Responsável Exemplo')
            ->assertDontSee($guardianAccount->email)
            ->assertDontSee(route('admin.accounts.password.reset', $guardianAccount), false)
            ->getContent();

        $otherGroupPosition = strpos($content, 'colspan="5">Equipe escolar</th>');
        $otherAccountsPosition = strpos($content, 'Equipe Escolar Exemplo');
        $familyGroupPosition = strpos($content, 'colspan="5">Alunos e responsáveis</th>');
        $studentPosition = strpos($content, 'Estudante Exemplo');

        $this->assertNotFalse($otherGroupPosition);
        $this->assertNotFalse($otherAccountsPosition);
        $this->assertNotFalse($familyGroupPosition);
        $this->assertNotFalse($studentPosition);
        $this->assertLessThan($otherAccountsPosition, $otherGroupPosition);
        $this->assertLessThan($familyGroupPosition, $otherAccountsPosition);
        $this->assertLessThan($studentPosition, $familyGroupPosition);

        $this->get(route('admin.accounts.index', ['q' => $guardianAccount->email]))
            ->assertOk()
            ->assertSee($studentAccount->email)
            ->assertDontSee(route('admin.accounts.password.reset', $guardianAccount), false);
    }

    public function test_only_administrators_can_manage_account_passwords(): void
    {
        $this->get(route('admin.accounts.index'))
            ->assertRedirect(route('login'));

        $teacher = User::factory()->create(['role' => 'professor']);
        $target = User::factory()->create(['role' => 'responsavel']);

        $this->actingAs($teacher)
            ->get(route('admin.accounts.index'))
            ->assertForbidden();

        $this->post(route('admin.accounts.password.reset', $target))
            ->assertForbidden();
    }

    public function test_administrator_can_create_an_institutional_account_with_a_one_time_password(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        $school = School::create([
        'name' => 'Escola Municipal de Teste',
        'municipality' => 'Campinas',
        'region' => 'SP',
        'address' => 'Rua de Teste, 10',
        'email' => 'escola-teste@example.test',
        ]);

        $response = $this->actingAs($administrator)
        ->post(route('admin.accounts.store'), [
            'name' => 'Professora Exemplo',
            'email' => 'professora@example.test',
            'role' => 'professor',
            'school_id' => $school->id,
        ])
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('Credencial temporária para Professora Exemplo.');

        preg_match('/id="temporary-password"[^>]*value="([^"]+)"/', $response->getContent(), $matches);
        $this->assertArrayHasKey(1, $matches);

        $account = User::query()->where('email', 'professora@example.test')->firstOrFail();
        $this->assertSame('professor', $account->role);
        $this->assertSame((int) $school->id, (int) $account->school_id);
        $this->assertTrue($account->must_change_password);
        $this->assertTrue(Hash::check(html_entity_decode($matches[1], ENT_QUOTES), $account->password));
    }

    public function test_administrator_can_filter_accounts_by_role_and_status(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        $activeTeacher = User::factory()->create([
        'role' => 'professor',
        'name' => 'Professor Ativo',
        'email' => 'teacher-active@example.test',
        'is_active' => true,
        ]);
        User::factory()->create([
        'role' => 'professor',
        'name' => 'Professor Inativo',
        'email' => 'teacher-inactive@example.test',
        'is_active' => false,
        ]);

        $this->actingAs($administrator)
        ->get(route('admin.accounts.index', ['role' => 'professor', 'status' => 'inactive']))
        ->assertOk()
        ->assertSee('teacher-inactive@example.test')
        ->assertDontSee($activeTeacher->email);
    }

    public function test_administrator_can_edit_accounts_without_changing_their_own_privileges(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        $firstSchool = School::create([
        'name' => 'Escola Municipal A',
        'municipality' => 'Campinas',
        'region' => 'SP',
        'address' => 'Rua A, 10',
        'email' => 'escola-a@example.test',
        ]);
        $secondSchool = School::create([
        'name' => 'Escola Municipal B',
        'municipality' => 'Campinas',
        'region' => 'SP',
        'address' => 'Rua B, 20',
        'email' => 'escola-b@example.test',
        ]);
        $teacher = User::factory()->create([
        'role' => 'professor',
        'school_id' => $firstSchool->id,
        ]);

        $this->actingAs($administrator)
        ->put(route('admin.accounts.update', $teacher), [
            'name' => 'Professor Atualizado',
            'email' => 'updated-teacher@example.test',
            'role' => 'secretaria',
            'school_id' => $secondSchool->id,
        ])
        ->assertRedirect(route('admin.accounts.index'));

        $this->assertDatabaseHas('users', [
        'id' => $teacher->id,
        'name' => 'Professor Atualizado',
        'email' => 'updated-teacher@example.test',
        'role' => 'secretaria',
        'school_id' => $secondSchool->id,
        ]);

        $this->put(route('admin.accounts.update', $administrator), [
        'name' => 'Administrador Atualizado',
        'email' => $administrator->email,
        'role' => 'professor',
        'school_id' => $firstSchool->id,
        ])->assertRedirect(route('admin.accounts.index'));

        $this->assertSame('administrador', $administrator->fresh()->role);
        $this->assertNull($administrator->fresh()->school_id);
    }

    public function test_deactivation_revokes_tokens_and_administrator_cannot_deactivate_self(): void
    {
        $administrator = User::factory()->create(['role' => 'administrador']);
        $guardian = User::factory()->create(['role' => 'responsavel']);
        [$tokenId] = explode('|', $guardian->createToken('family-app')->plainTextToken, 2);

        $this->actingAs($administrator)
        ->patch(route('admin.accounts.status', $guardian), ['is_active' => '0'])
        ->assertRedirect(route('admin.accounts.index'));

        $this->assertFalse($guardian->fresh()->is_active);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);

        $this->patch(route('admin.accounts.status', $administrator), ['is_active' => '0'])
        ->assertForbidden();
        $this->assertTrue($administrator->fresh()->is_active);
    }
}
