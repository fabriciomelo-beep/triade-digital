<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('As contas de demonstração só podem ser criadas em ambiente local ou de testes.');
        }

        $users = [
            ['name' => 'Professor', 'email' => 'professor@triadedigital.local', 'role' => 'professor'],
            ['name' => 'Coordenação', 'email' => 'coordenacao@triadedigital.local', 'role' => 'coordenacao'],
            ['name' => 'Direção', 'email' => 'direcao@triadedigital.local', 'role' => 'direcao'],
            ['name' => 'Secretaria', 'email' => 'secretaria@triadedigital.local', 'role' => 'secretaria'],
            ['name' => 'Gestão', 'email' => 'gestao@triadedigital.local', 'role' => 'gestao'],
        ];

        foreach ($users as $user) {
            $account = User::firstOrNew(['email' => $user['email']]);
            $isNewAccount = ! $account->exists;

            $account->name = $user['name'];
            $account->role = $user['role'];
            $account->must_change_password = false;

            if ($isNewAccount) {
                $account->password = Hash::make('password');
            }

            $account->save();
            $account->tokens()->delete();
        }
    }
}
