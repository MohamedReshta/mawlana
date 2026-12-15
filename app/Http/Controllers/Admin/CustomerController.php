<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('sales')
            ->withSum('sales as total_spent', 'total')
            ->withSum(['credits as total_debt' => fn ($q) => $q->unpaid()], 'remaining_amount')
            ->get();
        foreach ($customers as $c) {
            $c->total_profit = Sale::where('customer_id', $c->id)->sum('profit');
        }
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.form', ['customer' => new Customer]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $customer = Customer::create($validated);
        ActivityLog::log(
            'customer_created',
            Customer::class,
            $customer->id,
            "إضافة عميل: {$customer->name}"
        );

        return redirect()->route('admin.customers.index')
            ->with('success', 'تم إضافة العميل بنجاح');
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $customer->update($validated);
        ActivityLog::log(
            'customer_updated',
            Customer::class,
            $customer->id,
            "تعديل عميل: {$customer->name}"
        );

        return redirect()->route('admin.customers.index')
            ->with('success', 'تم تحديث العميل بنجاح');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->unpaidDebt() > 0) {
            return back()->with(
                'error',
                'لا يمكن حذف عميل عليه رصيد آجل متبقي.'
            );
        }

        $customerName = $customer->name;
        ActivityLog::log(
            'customer_deleted',
            Customer::class,
            $customer->id,
            "حذف عميل: {$customerName}"
        );
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'تم حذف العميل بنجاح');
    }
}
