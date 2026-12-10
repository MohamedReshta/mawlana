<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalEvaluation;
use App\Models\Product;
use App\Models\Shift;
use App\Models\CustomerCredit;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CapitalEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $initial = $request->input('initial_capital');

        // If no initial provided, use last saved evaluation's initial_capital if exists
        if ($initial === null) {
            $last = CapitalEvaluation::latest()->first();
            $initial = $last?->initial_capital ?? 0;
        }

        $inventoryValue = (float) Product::select(DB::raw('COALESCE(SUM(quantity * purchase_price),0) as total'))->value('total');

        // Cash: sum of closed shifts actual_cash + expected_cash for open shift
        $closedCash = (float) Shift::whereNotNull('closed_at')->sum('actual_cash');
        $openShift = Shift::findOpenFor();
        $openExpected = $openShift ? (float) $openShift->financialSummary()['expected_cash'] : 0.0;
        $cash = $closedCash + $openExpected;

        $customerCredits = (float) CustomerCredit::unpaid()->sum('remaining_amount');

        $supplierDebts = (float) Supplier::sum('credit_remaining');

        $expenses = 0.0; // No expenses table found in current system

        // initial capital is a reference only — do not add it to current assets
        $netCapital = (float) $inventoryValue + (float) $cash + (float) $customerCredits - (float) $supplierDebts - (float) $expenses;

        $difference = $netCapital - (float) $initial;

        $evaluations = CapitalEvaluation::latest()->paginate(15);

        return view('admin.capital.index', compact(
            'initial', 'inventoryValue', 'cash', 'customerCredits', 'supplierDebts', 'expenses', 'netCapital', 'difference', 'evaluations'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'initial_capital' => 'required|numeric|min:0',
        ]);

        $initial = (float) $data['initial_capital'];

        // Recompute values to store exact snapshot
        $inventoryValue = (float) Product::select(DB::raw('COALESCE(SUM(quantity * purchase_price),0) as total'))->value('total');
        $closedCash = (float) Shift::whereNotNull('closed_at')->sum('actual_cash');
        $openShift = Shift::findOpenFor();
        $openExpected = $openShift ? (float) $openShift->financialSummary()['expected_cash'] : 0.0;
        $cash = $closedCash + $openExpected;
        $customerCredits = (float) CustomerCredit::unpaid()->sum('remaining_amount');
        $supplierDebts = (float) Supplier::sum('credit_remaining');
        $expenses = 0.0;

        // initial capital is a reference only — compute net current value from actual data
        $netCapital = (float) $inventoryValue + (float) $cash + (float) $customerCredits - (float) $supplierDebts - (float) $expenses;
        $difference = $netCapital - $initial;

        $eval = CapitalEvaluation::create([
            'user_id' => auth()->id(),
            'initial_capital' => $initial,
            'inventory_value' => $inventoryValue,
            'cash' => $cash,
            'customer_credits' => $customerCredits,
            'supplier_debts' => $supplierDebts,
            'expenses' => $expenses,
            'net_capital' => $netCapital,
            'difference' => $difference,
        ]);

        // Log activity if ActivityLog exists
        if (class_exists(\App\Models\ActivityLog::class)) {
            \App\Models\ActivityLog::log('capital_evaluation_saved', CapitalEvaluation::class, $eval->id, "تقييم رأس المال تم حفظه: الفرق {$difference}");
        }

        return redirect()->route('admin.capital.index')->with('success', 'تم حفظ تقييم رأس المال.');
    }
}
