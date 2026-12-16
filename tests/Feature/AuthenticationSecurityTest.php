<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdministratorSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AuthenticationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_login_is_rate_limited(): void
    {
        $ip = '203.0.113.10';

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->post(route('login.store'), [
                    'email' => 'unknown@example.test',
                    'password' => 'wrong-password',
                ])
                ->assertRedirect();
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('login.store'), [
                'email' => 'unknown@example.test',
                'password' => 'wrong-password',
            ])
            ->assertStatus(429);
    }

    public function test_api_login_is_rate_limited(): void
    {
        $ip = '203.0.113.11';

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/login', [
                    'email' => 'unknown@example.test',
                    'password' => 'wrong-password',
                ])
                ->assertUnauthorized();
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/login', [
                'email' => 'unknown@example.test',
                'password' => 'wrong-password',
            ])
            ->assertStatus(429);
    }

    public function test_demo_seeder_is_local_only_and_preserves_existing_passwords(): void
    {
        $this->seed(UserSeeder::class);
        $user = User::query()->where('email', 'coordenacao@triadedigital.local')->firstOrFail();
        $this->assertFalse($user->must_change_password);
        $customPassword = Hash::make('UmaSenhaLocalSegura123');
        $user->password = $customPassword;
        $user->must_change_password = false;
        $user->save();
        [$tokenId] = explode('|', $user->createToken('test')->plainTextToken, 2);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenId]);

        $this->seed(UserSeeder::class);

        $this->assertSame($customPassword, $user->fresh()->password);
        $this->assertFalse($user->fresh()->must_change_password);
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app->instance('env', 'production');

        try {
            (new UserSeeder)->run();
            $this->fail('O seeder de demonstração não deve executar em produção.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'As contas de demonstração só podem ser criadas em ambiente local ou de testes.',
                $exception->getMessage(),
            );
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public function test_administrator_demo_account_does_not_require_password_change(): void
    {
        $previousPassword = Hash::make('password');
        $previousAccount = User::factory()->create([
            'email' => 'administrador@triadedigital.local',
            'role' => 'administrador',
            'password' => $previousPassword,
            'must_change_password' => true,
        ]);

        (new AdministratorSeeder)->run();

        $administrator = User::query()->where('email', 'admin@triadedigital.local')->firstOrFail();

        $this->assertSame($previousAccount->id, $administrator->id);
        $this->assertSame('administrador', $administrator->role);
        $this->assertSame($previousPassword, $administrator->password);
        $this->assertNull($administrator->school_id);
        $this->assertFalse($administrator->must_change_password);
        $this->assertTrue(Hash::check('password', $administrator->password));
        $this->assertDatabaseMissing('users', ['email' => 'administrador@triadedigital.local']);

        $customPassword = Hash::make('SenhaLocalAlterada123');
        $administrator->update(['password' => $customPassword]);
        (new AdministratorSeeder)->run();
        $this->assertSame($customPassword, $administrator->fresh()->password);

        $this->app->instance('env', 'production');

        try {
            (new AdministratorSeeder)->run();
            $this->fail('A conta administradora de demonstração não deve ser criada em produção.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'A conta administradora de demonstração só pode ser criada em ambiente local ou de testes.',
                $exception->getMessage(),
            );
        } finally {
            $this->app->instance('env', 'testing');
        }
    }
}
