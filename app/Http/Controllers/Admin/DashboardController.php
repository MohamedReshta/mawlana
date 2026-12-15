<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Sale::whereDate('created_at', today());
        $todaySales = (clone $today)->sum('total');
        $todayProfit = (clone $today)->sum('profit');
        $todayInvoices = (clone $today)->count();

        $month = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
        $monthSales = (clone $month)->sum('total');
        $monthProfit = (clone $month)->sum('profit');

        $todayStart = now()->startOfDay();
        $todayEnd = now();
        $todaySalesTotal = (float) $todaySales;
        $todayProfitTotal = (float) $todayProfit;
        $monthSalesTotal = (float) $monthSales;
        $monthProfitTotal = (float) $monthProfit;
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();
        $hours = range(0, $todayEnd->hour);
        $salesByHour = fn (Carbon $start, Carbon $end) => Sale::whereBetween('created_at', [$start, $end])
            ->get(['created_at', 'total'])
            ->groupBy(fn (Sale $sale) => (int) $sale->created_at->format('G'))
            ->map(fn ($sales) => (float) $sales->sum('total'))
            ->all();
        $todayHourlySales = $salesByHour($todayStart, $todayEnd);
        $yesterdayHourlySales = $salesByHour($yesterdayStart, $yesterdayEnd);
        $todayLabels = array_map(fn (int $hour) => sprintf('%02d:00', $hour), $hours);

        $weekStart = today()->subDays(6);
        $previousWeekStart = $weekStart->copy()->subDays(7);
        $previousWeekEnd = now()->subDays(7);
        $currentWeekTotals = $this->dailySalesTotals($weekStart, $todayEnd);
        $previousWeekTotals = $this->dailySalesTotals($previousWeekStart, $previousWeekEnd);
        $weekDates = collect(range(0, 6))->map(fn (int $offset) => $weekStart->copy()->addDays($offset));
        $weekProfitSummary = $this->profitSummary($weekStart, $todayEnd);

        $monthStart = now()->startOfMonth();
        $monthDay = now()->day;
        $previousMonthStart = $monthStart->copy()->subMonthNoOverflow();
        $previousMonthDay = min($monthDay, $previousMonthStart->daysInMonth);
        $previousMonthEnd = now()->subMonthNoOverflow();
        $currentMonthTotals = $this->dailySalesTotals($monthStart, $todayEnd);
        $previousMonthTotals = $this->dailySalesTotals($previousMonthStart, $previousMonthEnd);

        $salesChart = [
            'today' => $this->comparisonSeries(
                $todayLabels,
                array_map(fn (int $hour) => (float) ($todayHourlySales[$hour] ?? 0), $hours),
                array_map(fn (int $hour) => (float) ($yesterdayHourlySales[$hour] ?? 0), $hours),
                'اليوم حتى الآن',
                'أمس حتى نفس الساعة',
                'اليوم مقارنة بأمس حتى نفس الوقت'
            ),
            'week' => $this->comparisonSeries(
                $weekDates->map(fn (Carbon $date) => $date->format('d/m'))->all(),
                $weekDates->map(fn (Carbon $date) => $currentWeekTotals[$date->format('Y-m-d')] ?? 0)->all(),
                $weekDates->map(fn (Carbon $date) => $previousWeekTotals[$date->copy()->subDays(7)->format('Y-m-d')] ?? 0)->all(),
                'آخر 7 أيام',
                'الـ7 أيام السابقة',
                'آخر 7 أيام مقارنة بالـ7 أيام السابقة'
            ),
            'month' => $this->comparisonSeries(
                array_map(fn (int $day) => (string) $day, range(1, $monthDay)),
                array_map(fn (int $day) => $currentMonthTotals[$monthStart->copy()->addDays($day - 1)->format('Y-m-d')] ?? 0, range(1, $monthDay)),
                array_map(fn (int $day) => $day <= $previousMonthDay
                    ? ($previousMonthTotals[$previousMonthStart->copy()->addDays($day - 1)->format('Y-m-d')] ?? 0)
                    : 0, range(1, $monthDay)),
                'هذا الشهر حتى اليوم',
                "الشهر السابق حتى يوم {$previousMonthDay}",
                'هذا الشهر مقارنة بالفترة المناظرة من الشهر السابق'
            ),
        ];
        $profitAnalysis = [
            'today' => [
                'revenue' => $todaySalesTotal,
                'cost' => $todaySalesTotal - $todayProfitTotal,
                'gross_profit' => $todayProfitTotal,
            ],
            'week' => $weekProfitSummary,
            'month' => [
                'revenue' => $monthSalesTotal,
                'cost' => $monthSalesTotal - $monthProfitTotal,
                'gross_profit' => $monthProfitTotal,
            ],
        ];

        $monthlyProductSales = Sale::join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$monthStart, $todayEnd])
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.total) as total_revenue'),
                DB::raw('SUM(sale_items.profit) as total_profit')
            )
            ->groupBy('products.id', 'products.name');
        $topProducts = (clone $monthlyProductSales)
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();
        $topProfitProducts = (clone $monthlyProductSales)
            ->orderByDesc('total_profit')
            ->limit(5)
            ->get();

        $stagnantCutoff = now()->subDays(30);
        $stagnantProductsQuery = Product::where('quantity', '>', 0)
            ->where('created_at', '<=', $stagnantCutoff)
            ->whereDoesntHave('saleItems', fn ($query) => $query->whereHas(
                'sale',
                fn ($saleQuery) => $saleQuery->whereBetween('created_at', [$stagnantCutoff, $todayEnd])
            ));
        $stagnantProductCount = (clone $stagnantProductsQuery)->count();
        $stagnantProducts = (clone $stagnantProductsQuery)
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        $lowStockQuery = Product::lowStock();
        $lowStockCount = (clone $lowStockQuery)->count();
        $lowStockProducts = (clone $lowStockQuery)->orderBy('name')->limit(5)->get();

        $expiredProductsQuery = Product::where('quantity', '>', 0)
            ->whereDate('expiry_date', '<', today());
        $expiredProductCount = (clone $expiredProductsQuery)->count();
        $expiredProducts = (clone $expiredProductsQuery)
            ->orderBy('expiry_date')
            ->limit(5)
            ->get();

        $expiringProductsQuery = Product::where('quantity', '>', 0)
            ->whereBetween('expiry_date', [today(), today()->addDays(30)]);
        $expiringProductCount = (clone $expiringProductsQuery)->count();
        $expiringProducts = (clone $expiringProductsQuery)
            ->orderBy('expiry_date')
            ->limit(5)
            ->get();

        $inventoryValue = (float) Product::selectRaw(
            'COALESCE(SUM(quantity * purchase_price), 0) as total'
        )->value('total');
        $suppliersWithDebtQuery = Supplier::where('credit_remaining', '>', 0);
        $suppliersWithDebtCount = (clone $suppliersWithDebtQuery)->count();
        $suppliersWithDebt = (clone $suppliersWithDebtQuery)
            ->orderByDesc('credit_remaining')
            ->limit(5)
            ->get();
        $totalCustomerDebt = CustomerCredit::unpaid()->sum('remaining_amount');
        $debtorsCount = CustomerCredit::unpaid()->distinct('customer_id')->count('customer_id');
        $customersWithDebt = CustomerCredit::unpaid()
            ->join('customers', 'customers.id', '=', 'customer_credits.customer_id')
            ->select(
                'customers.id',
                'customers.name',
                DB::raw('SUM(customer_credits.remaining_amount) as total_debt')
            )
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_debt')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales', 'todayProfit', 'todayInvoices', 'inventoryValue',
            'monthSales', 'monthProfit', 'salesChart', 'profitAnalysis',
            'topProducts', 'topProfitProducts', 'stagnantProducts', 'stagnantProductCount',
            'lowStockProducts', 'lowStockCount',
            'expiredProducts', 'expiredProductCount',
            'expiringProducts', 'expiringProductCount',
            'suppliersWithDebt', 'suppliersWithDebtCount',
            'customersWithDebt', 'totalCustomerDebt', 'debtorsCount'
        ));
    }

    private function dailySalesTotals(Carbon $start, Carbon $end): array
    {
        return Sale::whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as sale_date, SUM(total) as total_sales')
            ->groupBy('sale_date')
            ->pluck('total_sales', 'sale_date')
            ->map(fn ($total) => (float) $total)
            ->all();
    }

    private function comparisonSeries(
        array $labels,
        array $current,
        array $previous,
        string $currentLabel,
        string $previousLabel,
        string $comparisonLabel
    ): array {
        $currentTotal = (float) array_sum($current);
        $previousTotal = (float) array_sum($previous);

        return [
            'labels' => $labels,
            'current' => $current,
            'previous' => $previous,
            'current_label' => $currentLabel,
            'previous_label' => $previousLabel,
            'comparison_label' => $comparisonLabel,
            'current_total' => $currentTotal,
            'previous_total' => $previousTotal,
            'change_percent' => $previousTotal > 0
                ? (($currentTotal - $previousTotal) / $previousTotal) * 100
                : null,
        ];
    }

    private function profitSummary(Carbon $start, Carbon $end): array
    {
        $totals = Sale::whereBetween('created_at', [$start, $end])
            ->selectRaw(
                'COALESCE(SUM(total), 0) as revenue, COALESCE(SUM(profit), 0) as gross_profit'
            )
            ->first();

        $revenue = (float) $totals->revenue;
        $grossProfit = (float) $totals->gross_profit;

        return [
            'revenue' => $revenue,
            'cost' => $revenue - $grossProfit,
            'gross_profit' => $grossProfit,
        ];
    }
}
