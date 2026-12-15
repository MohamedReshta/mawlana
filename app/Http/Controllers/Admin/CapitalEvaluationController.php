<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalEvaluation;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CapitalEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $initial = $request->validate([
            'initial_capital' => ['sometimes', 'numeric', 'min:0'],
        ])['initial_capital'] ?? null;
        if ($initial === null) {
            $last = CapitalEvaluation::latest()->first();
            $initial = $last?->initial_capital ?? 0;
        }
        $initial = (float) $initial;

        $figures = $this->currentFigures();
        $difference = $figures['netCapital'] - $initial;

        $evaluations = CapitalEvaluation::latest()->paginate(15);

        return view('admin.capital.index', compact('initial', 'difference', 'evaluations') + $figures);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'initial_capital' => 'required|numeric|min:0',
        ]);

        $initial = (float) $data['initial_capital'];

        $figures = $this->currentFigures();
        $difference = $figures['netCapital'] - $initial;

        $eval = CapitalEvaluation::create([
            'user_id' => auth()->id(),
            'initial_capital' => $initial,
            'inventory_value' => $figures['inventoryValue'],
            'cash' => $figures['cash'],
            'customer_credits' => $figures['customerCredits'],
            'supplier_debts' => $figures['supplierDebts'],
            'expenses' => 0,
            'net_capital' => $figures['netCapital'],
            'difference' => $difference,
        ]);

        // Log activity if ActivityLog exists
        if (class_exists(\App\Models\ActivityLog::class)) {
            \App\Models\ActivityLog::log('capital_evaluation_saved', CapitalEvaluation::class, $eval->id, "تقييم رأس المال تم حفظه: الفرق {$difference}");
        }

        return redirect()->route('admin.capital.index')->with('success', 'تم حفظ تقييم رأس المال.');
    }

    private function currentFigures(): array
    {
        $inventoryValue = (float) Product::select(DB::raw('COALESCE(SUM(quantity * purchase_price), 0) as total'))->value('total');
        $latestShiftIds = Shift::query()
            ->selectRaw('MAX(id)')
            ->groupBy('user_id');
        $cash = (float) Shift::query()
            ->whereIn('id', $latestShiftIds)
            ->get()
            ->sum(fn (Shift $shift) => $shift->isOpen()
                ? (float) $shift->financialSummary()['expected_cash']
                : (float) ($shift->actual_cash ?? 0));
        $customerCredits = (float) CustomerCredit::unpaid()->sum('remaining_amount');
        $supplierDebts = (float) Supplier::sum('credit_remaining');
        $netCapital = $inventoryValue + $cash + $customerCredits - $supplierDebts;

        return compact('inventoryValue', 'cash', 'customerCredits', 'supplierDebts', 'netCapital');
    }
}
