<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;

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
}
