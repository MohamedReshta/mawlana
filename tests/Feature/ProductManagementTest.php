<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_form_distinguishes_production_and_expiry_dates_and_saves_both(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('تاريخ الإنتاج')
            ->assertSee('تاريخ انتهاء الصلاحية')
            ->assertSee('تاريخ تصنيع المنتج المطبوع على العبوة');

        $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'barcode' => $product->barcode,
            'purchase_price' => 10,
            'sale_price' => 20,
            'quantity' => 4,
            'min_quantity' => 1,
            'production_date' => '2026-01-10',
            'expiry_date' => '2027-01-10',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame('2026-01-10', $product->fresh()->production_date->format('Y-m-d'));
        $this->assertSame('2027-01-10', $product->fresh()->expiry_date->format('Y-m-d'));
    }

    public function test_product_expiry_date_cannot_be_before_production_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'barcode' => $product->barcode,
                'purchase_price' => 10,
                'sale_price' => 20,
                'quantity' => 4,
                'min_quantity' => 1,
                'production_date' => '2026-02-10',
                'expiry_date' => '2026-01-10',
            ])
            ->assertSessionHasErrors('expiry_date');

        $this->assertNull($product->fresh()->production_date);
        $this->assertNull($product->fresh()->expiry_date);
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => 'منتج تواريخ',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 10,
            'sale_price' => 20,
            'quantity' => 4,
            'min_quantity' => 1,
        ]);
    }
}
