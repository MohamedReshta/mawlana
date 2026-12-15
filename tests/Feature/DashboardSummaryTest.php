<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['security.admin_pages_pin_hash' => Hash::make('1221')]);
    }

    public function test_dashboard_summary_uses_current_sales_debts_and_inventory_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'عميل عليه دين',
            'phone' => null,
        ]);
        $product = Product::create([
            'name' => 'منتج موجود بالمخزون',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 10,
            'sale_price' => 20,
            'quantity' => 4,
            'min_quantity' => 1,
        ]);

        Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 50,
            'profit' => 20,
            'created_at' => now(),
        ]);
        Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'credit',
            'total' => 40,
            'profit' => 10,
            'created_at' => now(),
        ]);
        $previousSale = Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 100,
            'profit' => 50,
        ]);
        $previousSale->forceFill(['created_at' => now()->subDay()])->save();
        CustomerCredit::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'total_amount' => 40,
            'paid_amount' => 10,
            'remaining_amount' => 30,
            'status' => 'unpaid',
        ]);
        Supplier::create([
            'name' => 'مورد بدون رصيد',
            'credit_given' => 0,
            'credit_remaining' => 0,
        ]);

        $response = $this->actingAs($admin);
        $response->post('/admin/access', ['pin' => '1221'])->assertRedirect('/admin');

        $response->get('/admin')
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertViewHas('todaySales', 90)
            ->assertViewHas('todayProfit', 30)
            ->assertViewHas('todayInvoices', 2)
            ->assertViewHas('inventoryValue', 40)
            ->assertViewHas('totalCustomerDebt', 30)
            ->assertViewHas('salesChart', function (array $chart) {
                $this->assertSame(90.0, $chart['today']['current_total']);
                $this->assertSame(100.0, $chart['today']['previous_total']);
                $this->assertSame(190.0, $chart['week']['current_total']);
                $this->assertSame(0.0, $chart['week']['previous_total']);
                $this->assertSame(190.0, $chart['month']['current_total']);

                return true;
            })
            ->assertViewHas('profitAnalysis', function (array $analysis) {
                $this->assertSame(90.0, $analysis['today']['revenue']);
                $this->assertSame(60.0, $analysis['today']['cost']);
                $this->assertSame(30.0, $analysis['today']['gross_profit']);
                $this->assertSame(190.0, $analysis['week']['revenue']);
                $this->assertSame(110.0, $analysis['week']['cost']);
                $this->assertSame(80.0, $analysis['week']['gross_profit']);

                return true;
            })
            ->assertSee('حركة المبيعات')
            ->assertSee('تحليل الربحية')
            ->assertSee('تكلفة البضاعة المباعة')
            ->assertDontSee('مصروفات التشغيل')
            ->assertDontSee('صافي الربح')
            ->assertSee('salesChart');
    }

    public function test_dashboard_ranks_products_and_flags_only_eligible_stagnant_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $fastSeller = $this->createProduct('الأكثر مبيعاً', 20, 30, 8);
        $mostProfitable = $this->createProduct('الأعلى ربحاً', 10, 100, 4);
        $stagnant = $this->createProduct('منتج راكد', 15, 25, 6);
        $recentlyAdded = $this->createProduct('منتج حديث', 10, 20, 5);
        $recentlySold = $this->createProduct('منتج مباع مؤخراً', 12, 24, 7);

        $stagnant->forceFill(['created_at' => now()->subDays(40)])->save();
        $recentlySold->forceFill(['created_at' => now()->subDays(60)])->save();

        $highQuantitySale = Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 300,
            'profit' => 100,
        ]);
        SaleItem::create([
            'sale_id' => $highQuantitySale->id,
            'product_id' => $fastSeller->id,
            'product_name' => $fastSeller->name,
            'quantity' => 10,
            'unit_price' => 30,
            'unit_cost' => 20,
            'total' => 300,
            'profit' => 100,
        ]);

        $highProfitSale = Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 200,
            'profit' => 180,
        ]);
        SaleItem::create([
            'sale_id' => $highProfitSale->id,
            'product_id' => $mostProfitable->id,
            'product_name' => $mostProfitable->name,
            'quantity' => 2,
            'unit_price' => 100,
            'unit_cost' => 10,
            'total' => 200,
            'profit' => 180,
        ]);

        $recentSale = Sale::create([
            'user_id' => $admin->id,
            'payment_method' => 'cash',
            'total' => 24,
            'profit' => 12,
        ]);
        SaleItem::create([
            'sale_id' => $recentSale->id,
            'product_id' => $recentlySold->id,
            'product_name' => $recentlySold->name,
            'quantity' => 1,
            'unit_price' => 24,
            'unit_cost' => 12,
            'total' => 24,
            'profit' => 12,
        ]);

        $this->actingAs($admin)->post('/admin/access', ['pin' => '1221']);

        $this->get('/admin')
            ->assertOk()
            ->assertViewHas('topProducts', function ($products) use ($fastSeller) {
                $this->assertSame($fastSeller->name, $products->first()->name);
                $this->assertSame(10, (int) $products->first()->total_sold);

                return true;
            })
            ->assertViewHas('topProfitProducts', function ($products) use ($mostProfitable) {
                $this->assertSame($mostProfitable->name, $products->first()->name);
                $this->assertSame(180.0, (float) $products->first()->total_profit);

                return true;
            })
            ->assertViewHas('stagnantProductCount', 1)
            ->assertViewHas('stagnantProducts', function ($products) use ($stagnant) {
                $this->assertSame([$stagnant->name], $products->pluck('name')->all());

                return true;
            })
            ->assertSee('مؤشر المنتجات الراكدة')
            ->assertSee('منتج راكد');
    }

    public function test_dashboard_alerts_use_expiry_stock_customer_and_supplier_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'عميل تنبيه',
            'phone' => null,
        ]);
        CustomerCredit::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'total_amount' => 80,
            'paid_amount' => 20,
            'remaining_amount' => 60,
            'status' => 'unpaid',
        ]);
        Supplier::create([
            'name' => 'مورد تنبيه',
            'credit_given' => 100,
            'credit_remaining' => 75,
        ]);

        $expiredProduct = $this->createProduct('منتج منتهي', 10, 20, 3);
        $expiredProduct->update(['expiry_date' => today()->subDay()]);

        $expiringProduct = $this->createProduct('منتج قرب انتهاءه', 10, 20, 4);
        $expiringProduct->update(['expiry_date' => today()->addDays(12)]);

        $lowStockProduct = Product::create([
            'name' => 'منتج مخزونه منخفض',
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => 5,
            'sale_price' => 15,
            'quantity' => 2,
            'min_quantity' => 5,
        ]);

        $this->actingAs($admin)->post('/admin/access', ['pin' => '1221']);

        $this->get('/admin')
            ->assertOk()
            ->assertViewHas('expiredProductCount', 1)
            ->assertViewHas('expiredProducts', fn ($products) => $products->pluck('name')->all() === ['منتج منتهي'])
            ->assertViewHas('expiringProductCount', 1)
            ->assertViewHas('expiringProducts', fn ($products) => $products->pluck('name')->all() === ['منتج قرب انتهاءه'])
            ->assertViewHas('lowStockCount', 1)
            ->assertViewHas('lowStockProducts', fn ($products) => $products->pluck('name')->all() === [$lowStockProduct->name])
            ->assertViewHas('customersWithDebt', fn ($customers) => $customers->first()->name === $customer->name
                && (float) $customers->first()->total_debt === 60.0)
            ->assertViewHas('suppliersWithDebtCount', 1)
            ->assertViewHas('suppliersWithDebt', fn ($suppliers) => $suppliers->first()->name === 'مورد تنبيه')
            ->assertSee('تنبيهات المحل')
            ->assertSee('منتجات منتهية الصلاحية')
            ->assertSee('قرب انتهاء الصلاحية')
            ->assertSee('مخزون منخفض')
            ->assertSee('ديون العملاء')
            ->assertSee('مستحقات التجار / الشركات')
            ->assertSee('مورد تنبيه')
            ->assertSee('عميل تنبيه');
    }

    private function createProduct(string $name, float $cost, float $price, int $quantity): Product
    {
        return Product::create([
            'name' => $name,
            'barcode' => fake()->unique()->numerify('#############'),
            'purchase_price' => $cost,
            'sale_price' => $price,
            'quantity' => $quantity,
            'min_quantity' => 1,
        ]);
    }
}
