<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $shifts = Shift::with('user')
            ->withSum('sales as calc_total_sales', 'total')
            ->withSum('sales as calc_total_profit', 'profit')
            ->withCount('sales as calc_sales_count')
            ->whereDate('opened_at', $date)
            ->orderByDesc('opened_at')
            ->get()
            ->each(function (Shift $shift) {
                if ($shift->isOpen()) {
                    $shift->total_sales = $shift->calc_total_sales;
                    $shift->total_profit = $shift->calc_total_profit;
                    $shift->sales_count = $shift->calc_sales_count;
                }
            });

        $aggregates = Shift::query()
            ->whereDate('opened_at', $date)
            ->groupBy('user_id')
            ->select(
                'user_id',
                DB::raw('SUM(total_sales) as total_sales'),
                DB::raw('SUM(total_profit) as total_profit'),
                DB::raw('SUM(sales_count) as sales_count'),
                DB::raw('COUNT(*) as shifts_count')
            )
            ->get()
            ->keyBy('user_id');

        $todaySummary = User::whereIn('id', $aggregates->keys())
            ->get()
            ->map(fn (User $user) => [
                'user' => $user,
                'total_sales' => $aggregates[$user->id]->total_sales,
                'total_profit' => $aggregates[$user->id]->total_profit,
                'sales_count' => $aggregates[$user->id]->sales_count,
                'shifts_count' => $aggregates[$user->id]->shifts_count,
            ]);

        return view('admin.shifts.index', compact('shifts', 'todaySummary', 'date'));
    }

    public function show(Shift $shift)
    {
        $shift->load(['user', 'sales.saleItems.product', 'sales.customer']);

        return view('admin.shifts.show', compact('shift'));
    }
}
