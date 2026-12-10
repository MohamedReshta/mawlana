<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Sale::whereDate('created_at', today());
        $todaySales = (clone $today)->sum('total');
        $todayProfit = (clone $today)->sum('profit');

        $month = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
        $monthSales = (clone $month)->sum('total');
        $monthProfit = (clone $month)->sum('profit');

        $topProducts = Sale::join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->whereMonth('sales.created_at', now()->month)
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::lowStock()->orderBy('name')->get();
        $suppliersWithDebt = Supplier::where('credit_remaining', '>', 0)->get();
        $totalCustomerDebt = CustomerCredit::unpaid()->sum('remaining_amount');
        $debtorsCount = CustomerCredit::unpaid()->distinct('customer_id')->count('customer_id');

        return view('admin.dashboard', compact(
            'todaySales', 'todayProfit', 'monthSales', 'monthProfit',
            'topProducts', 'lowStockProducts', 'suppliersWithDebt',
            'totalCustomerDebt', 'debtorsCount'
        ));
    }
}
