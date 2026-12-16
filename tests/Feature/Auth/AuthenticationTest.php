<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_authenticated_users_are_redirected_to_their_role_dashboard(): void
    {
        $dashboards = [
            'admin' => 'admin.dashboard',
            'teknisi' => 'teknisi.dashboard',
            'pelapor' => 'pelapor.dashboard',
        ];

        foreach ($dashboards as $role => $dashboard) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get('/')
                ->assertRedirect(route('login', absolute: false));

            $this->get('/login')
                ->assertRedirect(route('dashboard', absolute: false));

            $this->get('/dashboard')
                ->assertRedirect(route($dashboard, absolute: false));
        }
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
