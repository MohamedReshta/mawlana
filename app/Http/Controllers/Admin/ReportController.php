<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->validate([
            'period' => ['sometimes', 'in:day,month'],
        ])['period'] ?? 'month';
        $date = $request->validate([
            'date' => ['sometimes', 'date_format:' . ($period === 'day' ? 'Y-m-d' : 'Y-m')],
        ])['date'] ?? now()->format($period === 'day' ? 'Y-m-d' : 'Y-m');

        if ($period === 'day') {
            $salesQuery = Sale::whereDate('created_at', $date);
        } else {
            $year = substr($date, 0, 4);
            $month = substr($date, 5, 2);
            $salesQuery = Sale::whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        $salesSummary = $salesQuery
            ->selectRaw('COALESCE(SUM(total), 0) as total_sales, COALESCE(SUM(profit), 0) as total_profit')
            ->first();
        $totalSales = (float) $salesSummary->total_sales;
        $totalProfit = (float) $salesSummary->total_profit;

        $topProducts = Sale::join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'), DB::raw('SUM(sale_items.profit) as total_profit'))
            ->when($period === 'day', fn($q) => $q->whereDate('sales.created_at', $date))
            ->when($period === 'month', function ($q) use ($date) {
                $year = substr($date, 0, 4);
                $month = substr($date, 5, 2);
                $q->whereYear('sales.created_at', $year)->whereMonth('sales.created_at', $month);
            })
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $topCustomers = Customer::join('sales', 'customers.id', '=', 'sales.customer_id')
            ->when($period === 'day', fn($q) => $q->whereDate('sales.created_at', $date))
            ->when($period === 'month', function ($q) use ($date) {
                $year = substr($date, 0, 4);
                $month = substr($date, 5, 2);
                $q->whereYear('sales.created_at', $year)->whereMonth('sales.created_at', $month);
            })
            ->select('customers.name', DB::raw('SUM(sales.total) as total_spent'))
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact('totalSales', 'totalProfit', 'topProducts', 'topCustomers', 'period', 'date'));
    }
}
