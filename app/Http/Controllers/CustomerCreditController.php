<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\CustomerCredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerCreditController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'unpaid');

        $credits = CustomerCredit::with(['customer', 'sale', 'user'])
            ->when($status === 'unpaid', fn ($q) => $q->unpaid())
            ->when($status === 'paid', fn ($q) => $q->where('status', 'paid'))
            ->when($status === 'all', fn ($q) => $q)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $totalUnpaid = CustomerCredit::unpaid()->sum('remaining_amount');

        return view('credits.index', compact('credits', 'status', 'totalUnpaid'));
    }

    public function show(CustomerCredit $credit)
    {
        $customer = $credit->customer;
        $credits = CustomerCredit::with([
            'user',
            'sale.saleItems.product',
        ])
            ->where('customer_id', $credit->customer_id)
            ->unpaid()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $totalDebt = (float) $credits->sum('total_amount');
        $totalPaid = (float) $credits->sum('paid_amount');
        $remainingBalance = (float) $credits->sum('remaining_amount');

        return view('credits.show', compact(
            'customer',
            'credits',
            'totalDebt',
            'totalPaid',
            'remainingBalance'
        ));
    }

    public function creditCustomers()
    {
        $rows = CustomerCredit::unpaid()
            ->select(
                'customer_id',
                DB::raw('SUM(remaining_amount) as total_debt'),
                DB::raw('COUNT(*) as credits_count')
            )
            ->groupBy('customer_id')
            ->orderByDesc('total_debt')
            ->get();

        $customers = Customer::whereIn('id', $rows->pluck('customer_id'))
            ->get()
            ->keyBy('id');

        $summary = $rows->map(fn ($row) => (object) [
            'customer' => $customers[$row->customer_id],
            'total_debt' => $row->total_debt,
            'credits_count' => $row->credits_count,
        ]);

        return view('credits.customers', compact('summary'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer = Customer::find($data['customer_id']);
        $amount = (float) $data['amount'];

        $credit = CustomerCredit::create([
            'customer_id' => $data['customer_id'],
            'user_id' => auth()->id(),
            'total_amount' => $amount,
            'paid_amount' => 0,
            'remaining_amount' => $amount,
            'status' => 'unpaid',
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::log(
            'customer_credit_created',
            CustomerCredit::class,
            $credit->id,
            "تسجيل دين للعميل {$customer->name}: {$amount}"
        );

        return redirect()->route('admin.credits.index')
            ->with('success', 'تم تسجيل الدين بنجاح');
    }

    public function markAsPaid(CustomerCredit $credit)
    {
        if ($credit->status === 'paid') {
            return back()->with('info', 'هذا الدين مسدد بالفعل');
        }

        $credit->load('customer');
        $amount = (float) $credit->remaining_amount;
        $credit->applyPayment($amount);

        ActivityLog::log(
            'customer_credit_paid',
            CustomerCredit::class,
            $credit->id,
            "تسديد كامل دين العميل {$credit->customer->name}: {$amount}"
        );

        return back()->with('success', 'تم تسديد الدين بالكامل');
    }

    public function payCredit(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $remaining = (float) $data['amount'];

        DB::transaction(function () use ($customer, &$remaining) {
            $credits = CustomerCredit::where('customer_id', $customer->id)
                ->unpaid()
                ->orderBy('created_at')
                ->lockForUpdate()
                ->get();

            foreach ($credits as $credit) {
                if ($remaining <= 0) {
                    break;
                }
                $remaining = $credit->applyPayment($remaining);
            }
        });

        if ($remaining > 0) {
            return back()->with(
                'error',
                'المبلغ أكبر من إجمالي الدين المتبقي. تم تسديد ما يمكن فقط — المتبقي من الدفعة: ' . number_format($remaining, 2)
            );
        }

        ActivityLog::log(
            'customer_credit_payment',
            Customer::class,
            $customer->id,
            "تسديد دين العميل {$customer->name}: {$data['amount']}"
        );

        return back()->with('success', 'تم تسديد الدين بنجاح');
    }
}
