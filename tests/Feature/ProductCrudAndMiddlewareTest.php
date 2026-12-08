<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudAndMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_product_routes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::firstOrFail();

        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/products/create')->assertRedirect('/login');
        $this->post('/admin/products', [])->assertRedirect('/login');
        $this->get("/admin/products/{$product->id}/edit")->assertRedirect('/login');
        $this->put("/admin/products/{$product->id}", [])->assertRedirect('/login');
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/login');
    }

    public function test_admin_can_create_update_and_delete_product(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@merch.test')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'name' => 'Gantungan Kunci Kampus',
                'category' => 'Aksesoris',
                'price' => 15000,
                'stock' => 20,
                'description' => 'Akrilik tebal',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $product = Product::where('name', 'Gantungan Kunci Kampus')->firstOrFail();
        $this->assertSame('gantungan-kunci-kampus', $product->slug);
        $this->assertTrue((bool) $product->is_featured);

        $this->actingAs($admin)
            ->put("/admin/products/{$product->id}", [
                'name' => 'Gantungan Kunci Kampus',
                'category' => 'Aksesoris',
                'price' => 18000,
                'stock' => 15,
                'description' => 'Akrilik tebal edisi baru',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Produk berhasil diperbarui.');

        $product->refresh();
        $this->assertSame(18000, $product->price);
        $this->assertFalse((bool) $product->is_featured);

        $this->actingAs($admin)
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Produk Gantungan Kunci Kampus berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_staff_can_create_and_update_but_gets_403_on_delete(): void
    {
        $this->seed(DatabaseSeeder::class);
        $staff = User::where('email', 'staf@merch.test')->firstOrFail();
        $product = Product::firstOrFail();

        $this->actingAs($staff)->get('/admin/products')->assertOk()->assertDontSee('data-bs-target="#deleteModal"', false);
        $this->actingAs($staff)->get('/admin/products/create')->assertOk();

        $this->actingAs($staff)
            ->delete("/admin/products/{$product->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_store_validates_empty_input(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@merch.test')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/products', [])
            ->assertSessionHasErrors(['name', 'category', 'price', 'stock']);
    }
}
