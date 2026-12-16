<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdministratorSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('A conta administradora de demonstração só pode ser criada em ambiente local ou de testes.');
        }

        $email = 'admin@triadedigital.local';
        $previousAccount = User::query()
            ->where('email', 'administrador@triadedigital.local')
            ->first();
        $account = User::query()->where('email', $email)->first();

        if ($account && $previousAccount) {
            throw new RuntimeException('Existem duas contas administrativas; resolva o conflito de e-mail antes de executar o seeder.');
        }

        if (! $account && $previousAccount) {
            $previousAccount->email = $email;
            $account = $previousAccount;
        }

        $account ??= new User(['email' => $email]);
        $isNewAccount = ! $account->exists;
        $account->name = 'Administrador';
        $account->role = 'administrador';
        $account->must_change_password = false;

        if ($isNewAccount) {
            $account->password = Hash::make('password');
        }

        $account->save();
    }
}
