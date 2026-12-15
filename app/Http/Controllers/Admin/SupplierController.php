<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    public function index()
    {
        return view('admin.suppliers.index', ['suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.suppliers.form', ['supplier' => new Supplier]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'credit_given' => 'nullable|numeric|min:0',
        ]);
        $validated['credit_given'] = $validated['credit_given'] ?? 0;
        $validated['credit_remaining'] = $validated['credit_given'];
        $supplier = Supplier::create($validated);
        ActivityLog::log('supplier_created', Supplier::class, $supplier->id, "إضافة تاجر / شركة: {$supplier->name}");
        return redirect()->route('admin.suppliers.index')->with('success', 'تم إضافة التاجر / الشركة بنجاح');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);
        $supplier->update($validated);
        ActivityLog::log('supplier_updated', Supplier::class, $supplier->id, "تعديل تاجر / شركة: {$supplier->name}");
        return redirect()->route('admin.suppliers.index')->with('success', 'تم تحديث بيانات التاجر / الشركة بنجاح');
    }

    public function destroy(Supplier $supplier)
    {
        ActivityLog::log('supplier_deleted', Supplier::class, $supplier->id, "حذف تاجر / شركة: {$supplier->name}");
        $supplier->delete();
        return redirect()->route('admin.suppliers.index')->with('success', 'تم حذف التاجر / الشركة بنجاح');
    }

    public function addPayment(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ]);
        $amount = (float) $validated['amount'];

        DB::transaction(function () use ($supplier, $validated, $amount) {
            $lockedSupplier = Supplier::lockForUpdate()->findOrFail($supplier->id);
            $remaining = (float) $lockedSupplier->credit_remaining;

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'قيمة الدفعة أكبر من المبلغ المستحق للتاجر / الشركة.',
                ]);
            }

            SupplierPayment::create([
                'supplier_id' => $lockedSupplier->id,
                'user_id' => auth()->id(),
                'amount' => $amount,
                'notes' => $validated['notes'] ?? null,
            ]);
            $lockedSupplier->update([
                'credit_remaining' => max(0, round($remaining - $amount, 2)),
            ]);
        });

        ActivityLog::log(
            'supplier_payment',
            Supplier::class,
            $supplier->id,
            "دفعة: {$amount}" . (! empty($validated['notes']) ? " - {$validated['notes']}" : '')
        );

        return back()->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function addCredit(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ]);
        $amount = (float) $validated['amount'];

        DB::transaction(function () use ($supplier, $amount) {
            $lockedSupplier = Supplier::lockForUpdate()->findOrFail($supplier->id);
            $lockedSupplier->update([
                'credit_given' => round((float) $lockedSupplier->credit_given + $amount, 2),
                'credit_remaining' => round((float) $lockedSupplier->credit_remaining + $amount, 2),
            ]);
        });

        ActivityLog::log(
            'supplier_credit_added',
            Supplier::class,
            $supplier->id,
            "إضافة مشتريات/مستحقات للتاجر / الشركة: {$amount}" . (! empty($validated['notes']) ? " - {$validated['notes']}" : '')
        );

        return back()->with('success', 'تم إضافة المشتريات/المستحقات إلى الرصيد');
    }
}
