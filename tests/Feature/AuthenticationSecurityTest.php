<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_log_in(): void
    {
        User::create([
            'name' => 'Nasabah Nonaktif',
            'email' => 'nonaktif@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => false,
        ]);

        $this->post(route('login.store'), [
            'email' => 'nonaktif@example.test',
            'password' => 'password123',
        ])->assertRedirect()->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_on_the_next_authenticated_request(): void
    {
        $user = User::create([
            'name' => 'Nasabah Nonaktif',
            'email' => 'nonaktif-session@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts_per_minute(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'wrong@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('login.store'), [
            'email' => 'wrong@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
