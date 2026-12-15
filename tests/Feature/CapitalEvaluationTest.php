<?php

namespace Tests\Feature;

use App\Models\CapitalEvaluation;
use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shift;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CapitalEvaluationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['security.admin_pages_pin_hash' => Hash::make('1221')]);
    }

    public function test_capital_uses_the_latest_cash_position_per_user_and_saves_the_same_snapshot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);

        Shift::create([
            'user_id' => $cashier->id,
            'opened_at' => now()->subDays(2),
            'closed_at' => now()->subDay(),
            'opening_balance' => 0,
            'actual_cash' => 100,
        ]);
        Shift::create([
            'user_id' => $cashier->id,
            'opened_at' => now()->subDay(),
            'closed_at' => now(),
            'opening_balance' => 100,
            'actual_cash' => 120,
        ]);
        $openShift = Shift::create([
            'user_id' => $admin->id,
            'opened_at' => now(),
            'opening_balance' => 30,
        ]);
        Sale::create([
            'user_id' => $admin->id,
            'shift_id' => $openShift->id,
            'payment_method' => 'cash',
            'total' => 20,
            'profit' => 10,
        ]);

        Product::create([
            'name' => 'مخزون التقييم',
            'barcode' => 'capital-stock-1',
            'purchase_price' => 10,
            'sale_price' => 20,
            'quantity' => 3,
            'min_quantity' => 1,
        ]);
        $customer = Customer::create(['name' => 'عميل التقييم', 'phone' => null]);
        CustomerCredit::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'total_amount' => 20,
            'paid_amount' => 0,
            'remaining_amount' => 20,
            'status' => 'unpaid',
        ]);
        Supplier::create([
            'name' => 'تاجر التقييم',
            'credit_given' => 5,
            'credit_remaining' => 5,
        ]);

        $this->actingAs($admin);
        $this->get('/admin/capital')->assertViewIs('admin.pin');
        $this->post('/admin/access', ['pin' => '1221'])->assertRedirect('/admin/capital');

        $this->get('/admin/capital?initial_capital=200')
            ->assertOk()
            ->assertViewHas('cash', 170.0)
            ->assertViewHas('inventoryValue', 30.0)
            ->assertViewHas('customerCredits', 20.0)
            ->assertViewHas('supplierDebts', 5.0)
            ->assertViewHas('netCapital', 215.0)
            ->assertDontSee('المصروفات المحسوبة');

        $this->post('/admin/capital', ['initial_capital' => 200])
            ->assertRedirect('/admin/capital');

        $this->assertDatabaseHas('capital_evaluations', [
            'initial_capital' => 200,
            'cash' => 170,
            'inventory_value' => 30,
            'customer_credits' => 20,
            'supplier_debts' => 5,
            'net_capital' => 215,
            'difference' => 15,
        ]);
        $this->assertSame(1, CapitalEvaluation::count());
    }

    public function test_initial_capital_rejects_invalid_values(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->get('/admin/capital')->assertViewIs('admin.pin');
        $this->post('/admin/access', ['pin' => '1221'])->assertRedirect('/admin/capital');

        $this->get('/admin/capital?initial_capital=invalid')
            ->assertRedirect()
            ->assertSessionHasErrors('initial_capital');

        $this->post('/admin/capital', ['initial_capital' => -1])
            ->assertRedirect()
            ->assertSessionHasErrors('initial_capital');

        $this->assertSame(0, CapitalEvaluation::count());
    }

    public function test_saved_history_keeps_its_snapshot_separate_from_current_balances(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create(['name' => 'عميل سجل التقييم', 'phone' => null]);
        CustomerCredit::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'total_amount' => 30,
            'paid_amount' => 0,
            'remaining_amount' => 30,
            'status' => 'unpaid',
        ]);
        $savedEvaluation = CapitalEvaluation::create([
            'user_id' => $admin->id,
            'initial_capital' => 100,
            'customer_credits' => 12,
            'net_capital' => 12,
        ]);
        $savedEvaluation->forceFill(['created_at' => now()->subMonth()])->save();

        $this->actingAs($admin);
        $this->get('/admin/capital')->assertViewIs('admin.pin');
        $this->post('/admin/access', ['pin' => '1221'])->assertRedirect('/admin/capital');

        $this->get('/admin/capital')
            ->assertOk()
            ->assertViewHas('customerCredits', 30.0)
            ->assertViewHas('evaluations', function ($evaluations) use ($savedEvaluation) {
                $this->assertSame(12.0, (float) $evaluations->first()->customer_credits);
                $this->assertSame($savedEvaluation->id, $evaluations->first()->id);

                return true;
            })
            ->assertSee('كل صف لقطة محفوظة وقت إجراء التقييم');

        $this->post('/admin/capital', ['initial_capital' => 100])
            ->assertRedirect('/admin/capital');

        $this->assertDatabaseHas('capital_evaluations', [
            'id' => $savedEvaluation->id,
            'customer_credits' => 12,
        ]);
        $this->assertDatabaseHas('capital_evaluations', [
            'customer_credits' => 30,
        ]);
    }
}
