<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_customer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/customers', [
                'name' => 'عميل جديد',
                'phone' => '777123456',
            ])
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('success');

        $customer = Customer::where('name', 'عميل جديد')->firstOrFail();

        $this->actingAs($admin)
            ->put("/admin/customers/{$customer->id}", [
                'name' => 'عميل معدّل',
                'phone' => '733000000',
            ])
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('success');

        $this->assertSame('عميل معدّل', $customer->fresh()->name);
        $this->assertSame('733000000', $customer->fresh()->phone);

        $this->actingAs($admin)
            ->delete("/admin/customers/{$customer->id}")
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_customer_linked_to_sale_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create(['name' => 'عميل له فواتير', 'phone' => null]);

        $sale = Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'cash',
            'total' => 100,
            'profit' => 20,
        ]);

        $this->actingAs($admin)
            ->delete("/admin/customers/{$customer->id}")
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
        $this->assertNull($sale->fresh()->customer_id);
    }

    public function test_customer_with_unpaid_credit_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create(['name' => 'عميل عليه رصيد آجل', 'phone' => null]);

        $sale = Sale::create([
            'user_id' => $admin->id,
            'customer_id' => $customer->id,
            'payment_method' => 'credit',
            'total' => 100,
            'profit' => 20,
        ]);

        CustomerCredit::createForSale($sale);

        $this->actingAs($admin)
            ->delete("/admin/customers/{$customer->id}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
        $this->assertSame($customer->id, $sale->fresh()->customer_id);
    }
}
