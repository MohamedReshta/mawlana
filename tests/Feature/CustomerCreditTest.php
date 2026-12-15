<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCreditTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_debt_for_existing_customer_is_added_to_the_account_without_changing_invoice(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'عميل آجل',
            'phone' => null,
        ]);
        $credit = CustomerCredit::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'total_amount' => 100,
            'paid_amount' => 0,
            'remaining_amount' => 100,
            'status' => 'unpaid',
            'notes' => 'دين سابق',
        ]);

        $this->actingAs($admin)
            ->post('/admin/credits', [
                'customer_id' => $customer->id,
                'amount' => 50,
                'notes' => 'دين إضافي',
            ])
            ->assertRedirect('/admin/credits')
            ->assertSessionHas('success');

        $this->assertSame(2, CustomerCredit::where('customer_id', $customer->id)->count());
        $this->assertSame(100.0, (float) $credit->fresh()->total_amount);
        $this->assertSame(100.0, (float) $credit->fresh()->remaining_amount);
        $this->assertSame(150.0, (float) CustomerCredit::where('customer_id', $customer->id)->sum('remaining_amount'));
        $this->assertSame('دين إضافي', CustomerCredit::where('customer_id', $customer->id)
            ->where('notes', 'دين إضافي')
            ->firstOrFail()
            ->notes);
    }

    public function test_manual_debt_creates_a_new_credit_only_for_a_customer_with_no_unpaid_debt(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'عميل جديد',
            'phone' => null,
        ]);

        $this->actingAs($admin)
            ->post('/admin/credits', [
                'customer_id' => $customer->id,
                'amount' => 75,
            ])
            ->assertRedirect('/admin/credits');

        $this->assertSame(1, CustomerCredit::where('customer_id', $customer->id)->count());
        $this->assertSame(75.0, (float) CustomerCredit::firstOrFail()->remaining_amount);
    }

    public function test_credit_details_show_sale_items_and_can_be_printed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'عميل فاتورة آجل',
            'phone' => null,
        ]);
        $product = Product::create([
            'name' => 'منتج للتفاصيل',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 10,
            'sale_price' => 25,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);
        $sale = Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'credit',
            'total' => 50,
            'profit' => 30,
        ]);
        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'product_name' => 'منتج للتفاصيل',
            'quantity' => 2,
            'unit_price' => 25,
            'unit_cost' => 10,
            'total' => 50,
            'profit' => 30,
        ]);
        $credit = CustomerCredit::createForSale($sale);

        $secondProduct = Product::create([
            'name' => 'منتج ثاني',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 5,
            'sale_price' => 20,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);
        $secondSale = Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'credit',
            'total' => 40,
            'profit' => 30,
        ]);
        SaleItem::create([
            'sale_id' => $secondSale->id,
            'product_id' => $secondProduct->id,
            'product_name' => 'منتج ثاني',
            'quantity' => 2,
            'unit_price' => 20,
            'unit_cost' => 5,
            'total' => 40,
            'profit' => 30,
        ]);
        CustomerCredit::createForSale($secondSale);

        $this->actingAs($admin)
            ->get(route('admin.credits.show', $credit))
            ->assertOk()
            ->assertSee('كشف حساب الديون الحالية')
            ->assertSee('عدد عمليات الدين')
            ->assertSee('منتج للتفاصيل')
            ->assertSee('منتج ثاني')
            ->assertSee('90.00')
            ->assertSee('طباعة كشف الديون الحالية');
    }

    public function test_new_credit_sale_after_settlement_creates_a_new_debt_record(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $customer = Customer::create([
            'name' => 'عميل يسدد ثم يشتري',
            'phone' => null,
        ]);
        $previousSale = Sale::create([
            'user_id' => $cashier->id,
            'customer_id' => $customer->id,
            'payment_method' => 'credit',
            'total' => 80,
            'profit' => 30,
        ]);
        $previousProduct = Product::create([
            'name' => 'منتج الفاتورة المسددة',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 25,
            'sale_price' => 40,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);
        SaleItem::create([
            'sale_id' => $previousSale->id,
            'product_id' => $previousProduct->id,
            'product_name' => 'منتج الفاتورة المسددة',
            'quantity' => 2,
            'unit_price' => 40,
            'unit_cost' => 25,
            'total' => 80,
            'profit' => 30,
        ]);
        $previousCredit = CustomerCredit::createForSale($previousSale);
        $previousCredit->applyPayment(80);

        Shift::create([
            'user_id' => $cashier->id,
            'opened_at' => now(),
            'opening_balance' => 0,
        ]);
        $product = Product::create([
            'name' => 'مشتريات بعد التسديد',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 10,
            'sale_price' => 25,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);

        $this->actingAs($cashier)
            ->postJson('/pos/complete', [
                'payment_method' => 'credit',
                'customer_name' => $customer->name,
                'customer_phone' => null,
                'items' => [[
                    'product_id' => $product->id,
                    'quantity' => 1,
                ]],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $credits = CustomerCredit::where('customer_id', $customer->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $credits);
        $this->assertSame('paid', $credits[0]->status);
        $this->assertSame(80.0, (float) $credits[0]->total_amount);
        $this->assertSame(0.0, (float) $credits[0]->remaining_amount);
        $this->assertSame('unpaid', $credits[1]->status);
        $this->assertSame(25.0, (float) $credits[1]->total_amount);
        $this->assertSame(25.0, (float) $credits[1]->remaining_amount);
        $this->assertNotSame($credits[0]->sale_id, $credits[1]->sale_id);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.credits.show', $credits[1]))
            ->assertOk()
            ->assertSee('مشتريات بعد التسديد')
            ->assertDontSee('منتج الفاتورة المسددة')
            ->assertSee('25.00');
    }
}
