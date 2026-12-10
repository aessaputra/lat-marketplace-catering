<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_browses_catalog_with_only_available_menus(): void
    {
        $merchant = Merchant::factory()->create(['company_name' => 'Katering Ibu']);
        Menu::factory()->for($merchant)->create(['name' => 'Nasi Ayam', 'is_available' => true]);
        Menu::factory()->for($merchant)->create(['name' => 'Menu Rahasia', 'is_available' => false]);

        $empty = Merchant::factory()->create(['company_name' => 'Katering Kosong']);
        Menu::factory()->for($empty)->create(['name' => 'Menu Habis', 'is_available' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Katering Ibu')
            ->assertSee('Nasi Ayam')
            ->assertDontSee('Menu Rahasia')
            ->assertDontSee('Katering Kosong');
    }

    public function test_catalog_filters_by_keyword_and_location(): void
    {
        $match = Merchant::factory()->create([
            'company_name' => 'Dapur Ibu',
            'address' => 'Jl. Merdeka 10',
            'description' => 'Melayani acara kantor',
        ]);
        Menu::factory()->for($match)->create(['name' => 'Soto Betawi']);

        $other = Merchant::factory()->create([
            'company_name' => 'Katering Lain',
            'address' => 'Jl. Sudirman 20',
        ]);
        Menu::factory()->for($other)->create(['name' => 'Nasi Goreng']);

        $this->get('/?q=dapur')->assertSee('Dapur Ibu')->assertDontSee('Katering Lain');
        $this->get('/?q=SOTO')->assertSee('Dapur Ibu')->assertDontSee('Katering Lain');
        $this->get('/?q=kantor')->assertSee('Dapur Ibu')->assertDontSee('Katering Lain');
        $this->get('/?location=merdeka')->assertSee('Dapur Ibu')->assertDontSee('Katering Lain');
        $this->get('/?location=Tidak Ada')->assertDontSee('Dapur Ibu')->assertDontSee('Katering Lain');
    }

    public function test_catalog_filters_by_menu_category(): void
    {
        $drinks = Merchant::factory()->create(['company_name' => 'Katering Minum']);
        Menu::factory()->for($drinks)->create(['name' => 'Es Teh', 'category' => 'Minuman']);
        Menu::factory()->for($drinks)->create(['name' => 'Paket Alias', 'category' => 'Paket']);

        $package = Merchant::factory()->create(['company_name' => 'Katering Paket']);
        Menu::factory()->for($package)->create(['name' => 'Paket Hemat', 'category' => 'Paket']);

        $this->get('/?category=Minuman')
            ->assertSee('Katering Minum')
            ->assertSee('Es Teh')
            ->assertDontSee('Paket Alias')
            ->assertDontSee('Katering Paket');

        $this->get('/?category=Bukan Kategori')
            ->assertSee('Katering Minum')
            ->assertSee('Katering Paket');
    }

    public function test_array_query_parameters_do_not_crash_catalog(): void
    {
        $merchant = Merchant::factory()->create(['company_name' => 'Katering Aman']);
        Menu::factory()->for($merchant)->create(['name' => 'Nasi Ayam']);

        $this->get('/?q[]=nasi&location[]=x&category[]=Minuman')
            ->assertOk()
            ->assertSee('Katering Aman');
    }
}
