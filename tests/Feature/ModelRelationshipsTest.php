<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Office;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_merchant_or_office_profile(): void
    {
        $merchantUser = User::factory()->create();
        $merchant = Merchant::query()->create([
            'user_id' => $merchantUser->id,
            'company_name' => 'Catering Co',
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ]);

        $officeUser = User::factory()->create();
        $office = Office::query()->create([
            'user_id' => $officeUser->id,
            'company_name' => 'Office Co',
            'phone' => '08123456780',
            'address' => 'Jakarta',
        ]);

        $this->assertTrue($merchantUser->merchant->is($merchant));
        $this->assertTrue($merchant->user->is($merchantUser));
        $this->assertTrue($officeUser->office->is($office));
        $this->assertTrue($office->user->is($officeUser));
    }

    public function test_order_connects_office_merchant_menus_items_and_invoice(): void
    {
        $merchant = Merchant::query()->create([
            'user_id' => User::factory()->create()->id,
            'company_name' => 'Catering Co',
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ]);
        $office = Office::query()->create([
            'user_id' => User::factory()->create()->id,
            'company_name' => 'Office Co',
            'phone' => '08123456780',
            'address' => 'Jakarta',
        ]);
        $menu = Menu::query()->create([
            'merchant_id' => $merchant->id,
            'name' => 'Nasi Ayam',
            'description' => 'Lunch menu',
            'price' => 25000,
        ]);
        $order = Order::query()->create([
            'office_id' => $office->id,
            'merchant_id' => $merchant->id,
            'delivery_date' => '2026-12-10',
            'delivery_address' => 'Jakarta',
        ]);
        $item = OrderItem::query()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => 'Nasi Ayam',
            'unit_price' => 25000,
            'quantity' => 2,
            'subtotal' => 50000,
        ]);
        $invoice = Invoice::query()->create([
            'order_id' => $order->id,
            'number' => 'INV-2026-001',
            'total' => 50000,
        ]);

        $this->assertTrue($order->office->is($office));
        $this->assertTrue($order->merchant->is($merchant));
        $this->assertTrue($merchant->menus->sole()->is($menu));
        $this->assertTrue($office->orders->sole()->is($order));
        $this->assertTrue($merchant->orders->sole()->is($order));
        $this->assertTrue($order->items->sole()->is($item));
        $this->assertTrue($item->menu->is($menu));
        $this->assertTrue($order->invoice->is($invoice));
        $this->assertTrue($invoice->order->is($order));

        $menu->delete();

        $this->assertNull($item->fresh()->menu);
        $this->assertSame('Nasi Ayam', $item->fresh()->menu_name);
    }
}
