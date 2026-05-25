<?php

namespace Tests\Feature\Auth;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('patients.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_doctor_can_log_in_with_valid_credentials(): void
    {
        $doctor = Doctor::factory()->create();
        $user = User::factory()->doctor($doctor)->create([
            'email' => 'doctor@example.com',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'doctor@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('patients.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_authenticate_user(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_factory_can_create_doctor_linked_account(): void
    {
        $user = User::factory()->doctor()->create();

        $this->assertSame(User::ROLE_DOCTOR, $user->role);
        $this->assertNotNull($user->doctor_id);
        $this->assertNotNull($user->doctor);
    }

    public function test_user_factory_can_create_admin_without_doctor_link(): void
    {
        $user = User::factory()->admin()->create();

        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertNull($user->doctor_id);
    }
}
