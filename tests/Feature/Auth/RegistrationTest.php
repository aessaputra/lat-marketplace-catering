<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_merchant_can_register_with_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Merchant Owner',
            'email' => 'merchant@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'merchant',
            'company_name' => 'Catering Co',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka 1',
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::query()->where('email', 'merchant@example.com')->firstOrFail();

        $this->assertSame('merchant', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('merchants', [
            'user_id' => $user->id,
            'company_name' => 'Catering Co',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka 1',
        ]);
        $this->assertDatabaseMissing('offices', ['user_id' => $user->id]);
    }

    public function test_office_can_register_with_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Office Owner',
            'email' => 'office@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'office',
            'company_name' => 'Office Co',
            'phone' => '08123456780',
            'address' => 'Jl. Sudirman 2',
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::query()->where('email', 'office@example.com')->firstOrFail();

        $this->assertSame('office', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('offices', [
            'user_id' => $user->id,
            'company_name' => 'Office Co',
        ]);
        $this->assertDatabaseMissing('merchants', ['user_id' => $user->id]);
    }

    public function test_registration_rejects_unknown_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'company_name' => 'Admin Co',
            'phone' => '08123456789',
            'address' => 'Jl. Admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'used@example.com']);

        $response = $this->post('/register', [
            'name' => 'Office Owner',
            'email' => 'used@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'office',
            'company_name' => 'Office Co',
            'phone' => '08123456780',
            'address' => 'Jl. Sudirman 2',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $response = $this->post('/register', [
            'name' => 'Office Owner',
            'email' => 'office@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different123',
            'role' => 'office',
            'company_name' => 'Office Co',
            'phone' => '08123456780',
            'address' => 'Jl. Sudirman 2',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_requires_company_profile_fields(): void
    {
        $response = $this->post('/register', [
            'name' => 'Office Owner',
            'email' => 'office@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'office',
        ]);

        $response->assertSessionHasErrors(['company_name', 'phone', 'address']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
