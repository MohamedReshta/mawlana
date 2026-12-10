<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;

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
            'credit_remaining' => 'nullable|numeric|min:0',
        ]);
        $validated['credit_given'] = $validated['credit_given'] ?? 0;
        $validated['credit_remaining'] = $validated['credit_remaining'] ?? $validated['credit_given'];
        $supplier = Supplier::create($validated);
        ActivityLog::log('supplier_created', Supplier::class, $supplier->id, "إضافة مورد: {$supplier->name}");
        return redirect()->route('admin.suppliers.index')->with('success', 'تم إضافة المورد بنجاح');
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
        ActivityLog::log('supplier_updated', Supplier::class, $supplier->id, "تعديل مورد: {$supplier->name}");
        return redirect()->route('admin.suppliers.index')->with('success', 'تم تحديث المورد بنجاح');
    }

    public function destroy(Supplier $supplier)
    {
        ActivityLog::log('supplier_deleted', Supplier::class, $supplier->id, "حذف مورد: {$supplier->name}");
        $supplier->delete();
        return redirect()->route('admin.suppliers.index')->with('success', 'تم حذف المورد بنجاح');
    }

    public function addPayment(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);
        $amount = (float) $validated['amount'];
        $newRemaining = max(0, $supplier->credit_remaining - $amount);
        SupplierPayment::create([
            'supplier_id' => $supplier->id,
            'user_id' => auth()->id(),
            'amount' => $amount,
            'notes' => $validated['notes'] ?? null,
        ]);
        $supplier->update(['credit_remaining' => $newRemaining]);
        ActivityLog::log('supplier_payment', Supplier::class, $supplier->id, "دفعة: {$amount}");
        return back()->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function addCredit(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);
        $amount = (float) $validated['amount'];
        $supplier->increment('credit_given', $amount);
        $supplier->increment('credit_remaining', $amount);
        ActivityLog::log('supplier_credit_added', Supplier::class, $supplier->id, "إضافة دين: {$amount}");
        return back()->with('success', 'تم إضافة الدين بنجاح');
    }
}
