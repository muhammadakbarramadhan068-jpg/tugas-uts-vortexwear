<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VortexFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_open_orders(): void
    {
        $this->get('/orders')->assertRedirect('/login');
    }

    public function test_admin_login_redirects_and_orders_page_ok(): void
    {
        $this->post('/login', ['email' => 'admin@cwear.com', 'password' => 'password'])
            ->assertRedirect('/home');

        $this->assertAuthenticated();
        $this->get('/orders')->assertOk();
        $this->get('/categories')->assertOk();
    }

    public function test_customer_order_total_price_is_computed(): void
    {
        $customer = User::where('email', 'user@cwear.com')->firstOrFail();
        $material = Material::where('additional_price', 15000)->firstOrFail();
        $base = 100000;
        $product = Product::create([
            'category_id' => $this->seedCategoryId(),
            'name' => 'Kaos Uji',
            'description' => 'Produk untuk test.',
            'base_price' => $base,
            'mockup_image' => 'mockups/test.png',
        ]);

        $this->actingAs($customer)->post('/orders', [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'size' => 'L',
            'quantity' => 2,
        ])->assertRedirect('/orders');

        $this->assertSame(($base + 15000) * 2, Order::firstOrFail()->total_price);
    }

    private function seedCategoryId(): int
    {
        return (int) \App\Models\Category::query()->value('id');
    }

    public function test_order_menyimpan_warna_bahan(): void
    {
        $customer = User::where('email', 'user@cwear.com')->firstOrFail();
        $product = Product::firstOrFail();
        $material = Material::firstOrFail();

        $this->actingAs($customer)->get('/orders/create')
            ->assertOk()
            ->assertSee('name="color"', false);

        $this->actingAs($customer)->post('/orders', [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'size' => 'L',
            'color' => '#2F5D3A',
            'quantity' => 1,
        ])->assertRedirect('/orders');

        $this->assertDatabaseHas('orders', ['color' => '#2F5D3A']);
    }

    public function test_customer_is_blocked_from_master_data(): void
    {
        $customer = User::where('email', 'user@cwear.com')->firstOrFail();

        $this->actingAs($customer)->get('/categories')->assertForbidden();
        $this->actingAs($customer)->get('/products')->assertForbidden();
        $this->actingAs($customer)->get('/materials')->assertForbidden();
    }

    public function test_admin_can_run_full_category_crud(): void
    {
        $admin = User::where('email', 'admin@cwear.com')->firstOrFail();
        $this->actingAs($admin);

        $this->post('/categories', ['name' => 'Aksesoris', 'description' => 'Topi dan tas.'])
            ->assertRedirect('/categories');
        $category = \App\Models\Category::where('name', 'Aksesoris')->firstOrFail();

        $this->put("/categories/{$category->id}", ['name' => 'Aksesoris & Topi', 'description' => 'Topi, tas.'])
            ->assertRedirect('/categories');
        $this->assertSame('Aksesoris & Topi', $category->fresh()->name);

        $this->delete("/categories/{$category->id}")->assertRedirect('/categories');
        $this->assertNull($category->fresh());
    }

    public function test_category_name_is_required(): void
    {
        $admin = User::where('email', 'admin@cwear.com')->firstOrFail();

        $this->actingAs($admin)->post('/categories', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_only_admin_can_change_order_status(): void
    {
        $customer = User::where('email', 'user@cwear.com')->firstOrFail();
        $admin = User::where('email', 'admin@cwear.com')->firstOrFail();

        $this->actingAs($customer)->post('/orders', [
            'product_id' => Product::query()->value('id'),
            'material_id' => Material::query()->value('id'),
            'size' => 'M',
            'quantity' => 1,
        ])->assertRedirect('/orders');

        $order = Order::firstOrFail();

        $this->actingAs($customer)->put("/orders/{$order->id}", ['status' => 'Shipped'])->assertForbidden();
        $this->assertSame('Pending', $order->fresh()->status);

        $this->actingAs($admin)->put("/orders/{$order->id}", ['status' => 'Shipped'])->assertRedirect('/orders');
        $this->assertSame('Shipped', $order->fresh()->status);
    }
}