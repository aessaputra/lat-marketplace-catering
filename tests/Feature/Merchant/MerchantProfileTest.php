<?php

namespace Tests\Feature\Merchant;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_merchant_can_view_profile(): void
    {
        [$user] = $this->merchantUser();

        $this->actingAs($user)->get('/merchant/profile')
            ->assertOk()
            ->assertSee('Profil Merchant');
    }

    public function test_merchant_can_update_profile(): void
    {
        [$user, $merchant] = $this->merchantUser();

        $response = $this->actingAs($user)->put('/merchant/profile', [
            'company_name' => 'Katering Baru',
            'phone' => '081200000000',
            'address' => 'Jl. Baru 10',
            'description' => 'Deskripsi baru',
            'bank_name' => 'BNI',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Nama Pemilik',
        ]);

        $response->assertRedirect('/merchant/profile');

        $this->assertDatabaseHas('merchants', [
            'id' => $merchant->id,
            'company_name' => 'Katering Baru',
            'phone' => '081200000000',
            'address' => 'Jl. Baru 10',
            'description' => 'Deskripsi baru',
            'bank_name' => 'BNI',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Nama Pemilik',
        ]);
    }

    public function test_company_name_is_required(): void
    {
        [$user] = $this->merchantUser();

        $this->actingAs($user)->put('/merchant/profile', [
            'company_name' => '',
            'phone' => '081200000000',
            'address' => 'Jl. Baru 10',
        ])->assertSessionHasErrors('company_name');
    }

    public function test_office_user_cannot_update_merchant_profile(): void
    {
        $user = User::factory()->office()->create();

        $this->actingAs($user)->put('/merchant/profile', [
            'company_name' => 'Tidak Berhak',
            'phone' => '081200000000',
            'address' => 'Jl. Baru 10',
        ])->assertForbidden();
    }

    /**
     * @return array{0: User, 1: Merchant}
     */
    private function merchantUser(): array
    {
        $user = User::factory()->merchant()->create();
        $merchant = Merchant::factory()->for($user)->create();

        return [$user, $merchant];
    }
}
