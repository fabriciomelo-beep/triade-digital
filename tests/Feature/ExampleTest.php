<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_public_landing_page_and_login_are_available(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('landing')
            ->assertSee('Transformando a gestão escolar e combatendo a evasão.')
            ->assertSee('Entrar')
            ->assertSee('Acessar o Portal')
            ->assertSee('Diário de Classe')
            ->assertSee('Alerta Precoce de Evasão')
            ->assertSee('Comunicação Direta')
            ->assertSee('Fórum de Estudos')
            ->assertSee('Termos de Uso')
            ->assertSee('Privacidade e LGPD')
            ->assertSee(route('login'), false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Acesse sua conta')
            ->assertSee('Página inicial')
            ->assertSee(route('home'), false);
    }
}
