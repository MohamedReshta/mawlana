<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_report_only_includes_sales_and_rankings_from_the_selected_day(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create(['name' => 'عميل التقرير', 'phone' => null]);
        $product = Product::create([
            'name' => 'منتج التقرير',
            'barcode' => 'report-product-1',
            'purchase_price' => 10,
            'sale_price' => 20,
            'quantity' => 5,
            'min_quantity' => 1,
        ]);
        $selectedDate = now()->startOfMonth()->format('Y-m-d');
        $includedSale = Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'cash',
            'total' => 40,
            'profit' => 20,
        ]);
        $includedSale->forceFill(['created_at' => $selectedDate])->save();
        SaleItem::create([
            'sale_id' => $includedSale->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 20,
            'unit_cost' => 10,
            'total' => 40,
            'profit' => 20,
        ]);
        $outsideSale = Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 90,
            'profit' => 30,
        ]);
        $outsideSale->forceFill(['created_at' => now()->subMonthNoOverflow()->format('Y-m-d')])->save();

        $this->actingAs($admin)
            ->get('/admin/reports?period=day&date=' . $selectedDate)
            ->assertOk()
            ->assertViewIs('admin.reports.index')
            ->assertViewHas('totalSales', 40.0)
            ->assertViewHas('totalProfit', 20.0)
            ->assertViewHas('topProducts', function ($products) {
                $this->assertCount(1, $products);
                $this->assertSame(2, (int) $products->first()->total_sold);

                return true;
            })
            ->assertViewHas('topCustomers', function ($customers) {
                $this->assertCount(1, $customers);
                $this->assertSame(40.0, (float) $customers->first()->total_spent);

                return true;
            });
    }

    public function test_report_rejects_invalid_periods_and_dates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/reports?period=week')
            ->assertRedirect()
            ->assertSessionHasErrors('period');

        $this->get('/admin/reports?period=day&date=2026-12')
            ->assertRedirect()
            ->assertSessionHasErrors('date');
    }
}
