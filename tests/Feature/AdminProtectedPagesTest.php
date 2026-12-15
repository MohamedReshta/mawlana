<?php

namespace Tests\Feature;

use App\Models\CapitalEvaluation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProtectedPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['security.admin_pages_pin_hash' => Hash::make('1221')]);
    }

    public function test_dashboard_and_capital_pages_require_the_pin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get('/admin')->assertOk()->assertViewIs('admin.pin');
        $this->get('/admin/capital')->assertOk()->assertViewIs('admin.pin');

        $this->post('/admin/capital', ['initial_capital' => 100])
            ->assertOk()
            ->assertViewIs('admin.pin');

        $this->assertSame(0, CapitalEvaluation::count());
    }

    public function test_wrong_pin_keeps_the_requested_page_locked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get('/admin/capital')->assertViewIs('admin.pin');
        $this->post('/admin/access', ['pin' => '0000'])
            ->assertRedirect('/admin/capital')
            ->assertSessionHasErrors('pin');
        $this->get('/admin/capital')->assertViewIs('admin.pin');
    }

    public function test_correct_pin_unlocks_both_protected_pages_for_the_admin_session(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get('/admin/capital')->assertViewIs('admin.pin');
        $this->post('/admin/access', ['pin' => '1221'])->assertRedirect('/admin/capital');

        $this->get('/admin')->assertOk()->assertViewIs('admin.dashboard');
        $this->get('/admin/capital')->assertOk()->assertViewIs('admin.capital.index');
    }

    public function test_pin_access_is_not_granted_when_it_is_not_configured(): void
    {
        config(['security.admin_pages_pin_hash' => null]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin')->assertStatus(503);
    }

    public function test_non_admin_cannot_unlock_protected_pages_with_the_pin(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)->post('/admin/access', ['pin' => '1221'])
            ->assertRedirect('/pos');
    }
}
