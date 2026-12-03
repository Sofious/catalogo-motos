<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_catalogo_es_publico(): void
    {
        $this->get(route('repuesto.index'))->assertOk();
    }

    public function test_las_rutas_de_administracion_requieren_login(): void
    {
        $this->get(route('repuesto.create'))->assertRedirect(route('login'));
    }

    public function test_un_usuario_puede_iniciar_sesion(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@catalogo.test',
            'password' => Hash::make('Cambiar123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@catalogo.test',
            'password' => 'Cambiar123',
        ]);

        $response->assertRedirect(route('repuesto.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_credenciales_incorrectas_no_inician_sesion(): void
    {
        User::factory()->create([
            'email' => 'admin@catalogo.test',
            'password' => Hash::make('Cambiar123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'admin@catalogo.test',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_un_usuario_autenticado_puede_cerrar_sesion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('repuesto.index'));

        $this->assertGuest();
    }

    public function test_un_usuario_autenticado_puede_ver_el_formulario_de_creacion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('repuesto.create'))
            ->assertOk();
    }
}
