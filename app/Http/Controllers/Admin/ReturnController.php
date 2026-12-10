<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ReturnModel;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ReturnModel::with(['sale', 'product', 'user'])->latest()->paginate(20);
        return view('admin.returns.index', compact('returns'));
    }

    public function create()
    {
        return view('admin.returns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);
        $sale = Sale::with('saleItems')->findOrFail($validated['sale_id']);
        $item = $sale->saleItems->where('product_id', $validated['product_id'])->first();
        if (!$item || $item->quantity < $validated['quantity']) {
            return back()->with('error', 'الكمية غير صحيحة');
        }
        $amount = $item->unit_price * $validated['quantity'];
        ReturnModel::create([
            'sale_id' => $sale->id,
            'product_id' => $validated['product_id'],
            'user_id' => auth()->id(),
            'quantity' => $validated['quantity'],
            'amount' => $amount,
            'reason' => $validated['reason'] ?? null,
        ]);
        $product = \App\Models\Product::find($validated['product_id']);
        $product->increment('quantity', $validated['quantity']);
        ActivityLog::log('return_created', ReturnModel::class, null, "إرجاع منتج - فاتورة {$sale->id}");
        return redirect()->route('admin.returns.index')->with('success', 'تم تسجيل المرتجع بنجاح');
    }
}
