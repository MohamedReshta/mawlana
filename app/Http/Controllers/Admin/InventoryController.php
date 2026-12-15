<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier')->orderBy('name')->get();
        $lowStock = Product::with('supplier')->lowStock()->orderBy('name')->get();

        return view('admin.inventory.index', compact('products', 'lowStock'));
    }

    // جرد منتج واحد
    public function adjustSingle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'actual_quantity' => 'nullable|integer|min:0',
            'number_of_packages' => 'nullable|integer|min:0',
            'number_of_single_units' => 'nullable|integer|min:0',
            'reason' => 'required|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $before = $product->quantity;
        $after = $product->quantityFromInput($validated);
        $diff = $after - $before;

        if ($diff === 0) {
            return back()->with('info', 'لم يتغير شيء - الكمية مطابقة');
        }

        // تسجيل عملية الجرد
        InventoryAdjustment::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'quantity_before' => $before,
            'quantity_after' => $after,
            'difference' => $diff,
            'reason' => $validated['reason'],
        ]);

        // تحديث الكمية
        $product->update(['quantity' => $after]);

        // تسجيل في السجل
        ActivityLog::log(
            'inventory_adjustment',
            Product::class,
            $product->id,
            "جرد منتج واحد: {$product->name} | الفرق: {$diff} | السبب: {$validated['reason']}"
        );

        return back()->with('success', "✅ تم تسجيل الجرد بنجاح! الفرق: {$diff} ({$validated['reason']})");
    }

    // جرد شامل (كل المنتجات)
    public function adjustBulk(Request $request)
    {
        $validated = $request->validate([
            'inventories' => 'required|array',
            'inventories.*.product_id' => 'required|exists:products,id',
            'inventories.*.actual_quantity' => 'required|integer|min:0',
            'inventories.*.number_of_packages' => 'nullable|integer|min:0',
            'inventories.*.number_of_single_units' => 'nullable|integer|min:0',
            'reason' => 'required|string|max:500',
        ]);

        $reason = $validated['reason'];
        $totalDiff = 0;
        $adjustmentCount = 0;

        foreach ($validated['inventories'] as $inventory) {
            $product = Product::findOrFail($inventory['product_id']);
            $before = $product->quantity;
            $after = $product->quantityFromInput($inventory);
            $diff = $after - $before;

            // تسجيل فقط إذا كان هناك فرق
            if ($diff !== 0) {
                InventoryAdjustment::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'quantity_before' => $before,
                    'quantity_after' => $after,
                    'difference' => $diff,
                    'reason' => $reason,
                ]);

                $product->update(['quantity' => $after]);
                $totalDiff += abs($diff);
                $adjustmentCount++;

                ActivityLog::log(
                    'inventory_adjustment',
                    Product::class,
                    $product->id,
                    "جرد شامل: {$product->name} | الفرق: {$diff}"
                );
            }
        }

        if ($adjustmentCount === 0) {
            return back()->with('info', 'لم تتغير أي كميات');
        }

        return back()->with('success', "✅ تم تسجيل الجرد الشامل بنجاح! تم تعديل {$adjustmentCount} منتج");
    }

    public function getProductByBarcode(string $barcode)
    {
        $product = Product::findByBarcode($barcode);

        if (!$product) {
            return response()->json(['error' => 'المنتج غير موجود'], 404);
        }

        return response()->json($product->only([
            'id', 'name', 'barcode', 'quantity',
            'has_package', 'package_name', 'units_per_package',
        ]));
    }

/**
     * إضافة مخزون من التاجر أو الشركة مع دعم التغليف
     */
    public function addStock(Request $request)
    {
        // Basic validation
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'reason' => 'required|string|max:500',
        ]);

        $product = Product::findOrFail($request->input('product_id'));

        // If product is configured to use packaging, ensure units_per_package is set and valid
        if ($product->has_package) {
            if (empty($product->units_per_package) || (int) $product->units_per_package <= 0) {
                return back()
                    ->withErrors(['units_per_package' => 'وحدة "units_per_package" غير مضبوطة للمنتج. الرجاء تعديل المنتج وتعيين قيمة موجبة.'])
                    ->withInput();
            }
        }

        // Conditional validation depending on whether product uses packaging
        if ($product->has_package && $product->units_per_package) {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'number_of_packages' => 'nullable|integer|min:0',
                'number_of_single_units' => 'nullable|integer|min:0',
            ]);

            $validator->after(function ($v) use ($request) {
                $packages = (int) ($request->input('number_of_packages') ?? 0);
                $singleUnits = (int) ($request->input('number_of_single_units') ?? 0);
                if ($packages === 0 && $singleUnits === 0) {
                    $v->errors()->add('number_of_packages', 'يجب إدخال عدد التغليفات أو الوحدات');
                }
            });

            $validator->validate();

            $unitsToAdd = $product->quantityFromInput([
                'number_of_packages' => $request->input('number_of_packages'),
                'number_of_single_units' => $request->input('number_of_single_units'),
            ]);
        } else {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'quantity' => 'required|integer|min:1',
            ]);

            $validator->validate();

            $unitsToAdd = $product->quantityFromInput(['quantity' => $request->input('quantity')]);
        }

        $before = $product->quantity;
        $after = $before + $unitsToAdd;

        // Update product quantity
        $product->update(['quantity' => $after]);

        // Record adjustment
        InventoryAdjustment::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'quantity_before' => $before,
            'quantity_after' => $after,
            'difference' => $unitsToAdd,
            'reason' => $product->has_package ? "إضافة مخزون: {$request->input('number_of_packages', 0)} {$product->package_name} + {$request->input('number_of_single_units', 0)} piece - {$request->input('reason')}" : "إضافة مخزون: {$request->input('reason')}",
        ]);

        ActivityLog::log(
            'inventory_add_stock',
            Product::class,
            $product->id,
            $product->has_package
                ? "إضافة مخزون (مع تغليف): {$product->name} | {$request->input('number_of_packages', 0)} {$product->package_name} + {$request->input('number_of_single_units', 0)} piece | الإجمالي: {$unitsToAdd} وحدة | السبب: {$request->input('reason')}"
                : "إضافة مخزون: {$product->name} | الكمية: {$unitsToAdd} | السبب: {$request->input('reason')}"
        );

        return back()->with('success', $product->has_package
            ? "✅ تم إضافة {$request->input('number_of_packages', 0)} {$product->package_name} + {$request->input('number_of_single_units', 0)} piece ({$unitsToAdd} وحدة)!"
            : "✅ تم إضافة {$unitsToAdd} وحدة بنجاح!");
    }
}
