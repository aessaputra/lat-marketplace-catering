<?php

namespace Tests\Feature\Merchant;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_merchant_area(): void
    {
        $this->get('/merchant/dashboard')->assertRedirect('/login');
    }

    public function test_office_user_cannot_access_merchant_area(): void
    {
        $user = User::factory()->office()->create();

        $this->actingAs($user)->get('/merchant/dashboard')->assertForbidden();
    }

    public function test_merchant_user_cannot_access_office_area(): void
    {
        $user = User::factory()->merchant()->create();
        Merchant::factory()->for($user)->create();

        $this->actingAs($user)->get('/office/dashboard')->assertForbidden();
    }

    public function test_dashboard_redirects_merchant_to_merchant_portal(): void
    {
        $user = User::factory()->merchant()->create();
        Merchant::factory()->for($user)->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/merchant/dashboard');
    }

    public function test_dashboard_redirects_office_to_office_portal(): void
    {
        $user = User::factory()->office()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/office/dashboard');
    }
}
