<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosSaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_cash_sale_without_customer_uses_the_product_price_and_reduces_stock(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $product = $this->createProduct();

        $response = $this->actingAs($user)->postJson('/pos/complete', [
            'payment_method' => 'cash',
            'paid_amount' => 25,
            'customer_name' => null,
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 0.01,
            ]],
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $sale = Sale::firstOrFail();

        $this->assertNull($sale->customer_id);
        $this->assertSame(25.0, (float) $sale->total);
        $this->assertSame(25.0, (float) $sale->saleItems->first()->unit_price);
        $this->assertSame(4, $product->fresh()->quantity);
    }

    public function test_cash_sale_rejects_payment_below_total_without_changing_stock(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $product = $this->createProduct();

        $this->actingAs($user)->postJson('/pos/complete', [
            'payment_method' => 'cash',
            'paid_amount' => 10,
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 25,
            ]],
        ])->assertUnprocessable();

        $this->assertSame(0, Sale::count());
        $this->assertSame(5, $product->fresh()->quantity);
    }

    public function test_credit_sale_requires_a_customer_name_and_creates_a_credit(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $product = $this->createProduct();

        $this->actingAs($user)->postJson('/pos/complete', [
            'payment_method' => 'credit',
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 25,
            ]],
        ])->assertUnprocessable();

        $this->assertSame(0, Sale::count());

        $this->actingAs($user)->postJson('/pos/complete', [
            'payment_method' => 'credit',
            'customer_name' => 'عميل آجل',
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 25,
            ]],
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertSame(1, Customer::where('name', 'عميل آجل')->count());
        $this->assertSame(25.0, (float) CustomerCredit::firstOrFail()->remaining_amount);
    }

    public function test_sale_rejects_quantity_above_stock_instead_of_selling_a_partial_quantity(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $product = $this->createProduct();

        $this->actingAs($user)->postJson('/pos/complete', [
            'payment_method' => 'cash',
            'paid_amount' => 150,
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 6,
                'unit_price' => 25,
            ]],
        ])->assertUnprocessable();

        $this->assertSame(0, Sale::count());
        $this->assertSame(5, $product->fresh()->quantity);
    }

    public function test_shift_expected_cash_counts_cash_sales_but_not_card_or_credit_sales(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $shift = Shift::create([
            'user_id' => $user->id,
            'opened_at' => now(),
            'opening_balance' => 50,
        ]);

        foreach ([
            ['cash', 10],
            ['card', 20],
            ['credit', 30],
        ] as [$paymentMethod, $total]) {
            Sale::create([
                'user_id' => $user->id,
                'shift_id' => $shift->id,
                'payment_method' => $paymentMethod,
                'total' => $total,
                'profit' => 0,
            ]);
        }

        $summary = $shift->financialSummary();

        $this->assertSame(60.0, $summary['total_sales']);
        $this->assertSame(60.0, $summary['net_total']);
        $this->assertSame(60.0, $summary['expected_cash']);

        $this->actingAs($user)->postJson('/pos/shift/close', [
            'actual_cash' => 60,
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertNotNull($shift->fresh()->closed_at);
        $this->assertSame(60.0, (float) $shift->fresh()->expected_cash);
        $this->assertSame(0.0, (float) $shift->fresh()->difference);
    }

    public function test_shift_cannot_be_closed_with_a_negative_cash_count(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $shift = Shift::create([
            'user_id' => $user->id,
            'opened_at' => now(),
            'opening_balance' => 0,
        ]);

        $this->actingAs($user)->postJson('/pos/shift/close', [
            'actual_cash' => -1,
        ])->assertUnprocessable();

        $this->assertNull($shift->fresh()->closed_at);
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => 'اختبار منتج',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 10,
            'sale_price' => 25,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);
    }
}
