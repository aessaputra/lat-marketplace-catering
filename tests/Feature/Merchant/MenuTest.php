<?php

namespace Tests\Feature\Merchant;

use App\Models\Menu;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_merchant_only_sees_own_menus(): void
    {
        [$user, $merchant] = $this->merchantUser();
        Menu::factory()->for($merchant)->create(['name' => 'Menu Sendiri']);

        $otherMerchant = Merchant::factory()->create();
        Menu::factory()->for($otherMerchant)->create(['name' => 'Menu Lain']);

        $this->actingAs($user)->get('/merchant/menus')
            ->assertOk()
            ->assertSee('Menu Sendiri')
            ->assertDontSee('Menu Lain');
    }

    public function test_merchant_can_create_menu_with_photo(): void
    {
        Storage::fake('public');
        [$user, $merchant] = $this->merchantUser();

        $response = $this->actingAs($user)->post('/merchant/menus', [
            'name' => 'Paket Nasi',
            'description' => 'Nasi, lauk, sayur',
            'price' => 25000,
            'category' => Menu::CATEGORIES[0],
            'is_available' => '1',
            'image' => UploadedFile::fake()->create('menu.jpg', 100, 'image/jpeg'),
        ]);

        $response->assertRedirect('/merchant/menus');

        $menu = Menu::query()->firstOrFail();
        $this->assertSame($merchant->id, $menu->merchant_id);
        $this->assertTrue($menu->is_available);
        Storage::disk('public')->assertExists($menu->image_path);
    }

    public function test_menu_requires_photo(): void
    {
        [$user] = $this->merchantUser();

        $this->actingAs($user)->post('/merchant/menus', [
            'name' => 'Paket Nasi',
            'description' => 'Nasi, lauk, sayur',
            'price' => 25000,
            'category' => Menu::CATEGORIES[0],
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_merchant_can_update_menu_and_replace_photo(): void
    {
        Storage::fake('public');
        [$user, $merchant] = $this->merchantUser();

        $oldPhoto = UploadedFile::fake()->create('old.jpg', 100, 'image/jpeg')->store('menus', 'public');
        $menu = Menu::factory()->for($merchant)->create([
            'name' => 'Menu Lama',
            'image_path' => $oldPhoto,
        ]);

        $response = $this->actingAs($user)->put("/merchant/menus/{$menu->id}", [
            'name' => 'Menu Baru',
            'description' => 'Deskripsi baru',
            'price' => 30000,
            'category' => Menu::CATEGORIES[1],
            'image' => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
        ]);

        $response->assertRedirect('/merchant/menus');

        $menu->refresh();
        $this->assertSame('Menu Baru', $menu->name);
        $this->assertSame(30000, $menu->price);
        $this->assertNotSame($oldPhoto, $menu->image_path);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($menu->image_path);
    }

    public function test_merchant_cannot_update_another_merchants_menu(): void
    {
        [$user] = $this->merchantUser();
        $other = Menu::factory()->create();

        $this->actingAs($user)->put("/merchant/menus/{$other->id}", [
            'name' => 'Curang',
            'description' => 'Tidak boleh',
            'price' => 1000,
            'category' => Menu::CATEGORIES[0],
        ])->assertNotFound();

        $this->assertSame($other->name, $other->refresh()->name);
    }

    public function test_merchant_can_toggle_availability(): void
    {
        [$user, $merchant] = $this->merchantUser();
        $menu = Menu::factory()->for($merchant)->create(['is_available' => true]);

        $this->actingAs($user)
            ->patch("/merchant/menus/{$menu->id}/availability")
            ->assertRedirect('/merchant/menus');

        $this->assertFalse($menu->refresh()->is_available);
    }

    public function test_merchant_can_delete_menu_and_photo(): void
    {
        Storage::fake('public');
        [$user, $merchant] = $this->merchantUser();
        $photo = UploadedFile::fake()->create('to-delete.jpg', 100, 'image/jpeg')->store('menus', 'public');
        $menu = Menu::factory()->for($merchant)->create(['image_path' => $photo]);

        $this->actingAs($user)
            ->delete("/merchant/menus/{$menu->id}")
            ->assertRedirect('/merchant/menus');

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_office_user_cannot_manage_menus(): void
    {
        $user = User::factory()->office()->create();

        $this->actingAs($user)->get('/merchant/menus')->assertForbidden();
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
