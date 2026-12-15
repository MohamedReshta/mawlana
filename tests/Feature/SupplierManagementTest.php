<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_supplier_purchases_update_same_supplier_and_full_payment_marks_it_clear(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $supplier = Supplier::create([
            'name' => 'مورد واحد',
            'credit_given' => 100,
            'credit_remaining' => 100,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.suppliers.credit', $supplier), [
                'amount' => 50,
                'notes' => 'مشتريات إضافية',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(1, Supplier::count());
        $this->assertSame(150.0, (float) $supplier->fresh()->credit_given);
        $this->assertSame(150.0, (float) $supplier->fresh()->credit_remaining);

        $this->post(route('admin.suppliers.payment', $supplier), [
            'amount' => 150,
            'notes' => 'تسديد كامل',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(0.0, (float) $supplier->fresh()->credit_remaining);
        $this->assertDatabaseHas('supplier_payments', [
            'supplier_id' => $supplier->id,
            'amount' => 150,
        ]);

        $this->get(route('admin.suppliers.index'))
            ->assertOk()
            ->assertSee('✓ خالص')
            ->assertSee('المستحق حالياً')
            ->assertDontSee('إجمالي المستحقات')
            ->assertDontSee('عليه مستحقات');

        $this->post(route('admin.suppliers.credit', $supplier), [
            'amount' => 25,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(1, Supplier::count());
        $this->assertSame(175.0, (float) $supplier->fresh()->credit_given);
        $this->assertSame(25.0, (float) $supplier->fresh()->credit_remaining);

        $this->get(route('admin.suppliers.index'))
            ->assertSee('25.00')
            ->assertSee('عليه مستحقات')
            ->assertSee('تسجيل دفعة');
    }

    public function test_supplier_payment_cannot_exceed_current_balance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $supplier = Supplier::create([
            'name' => 'مورد مستحق',
            'credit_given' => 100,
            'credit_remaining' => 40,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.suppliers.payment', $supplier), ['amount' => 41])
            ->assertSessionHasErrors('amount');

        $this->assertSame(40.0, (float) $supplier->fresh()->credit_remaining);
        $this->assertSame(0, SupplierPayment::count());
    }
}
