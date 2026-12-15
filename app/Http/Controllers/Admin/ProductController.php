<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier')->orderBy('name')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product,
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:products,barcode',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'number_of_packages' => 'nullable|integer|min:0',
            'number_of_single_units' => 'nullable|integer|min:0',
            'min_quantity' => 'nullable|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'production_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:production_date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'has_package' => 'nullable|boolean',
            'package_name' => 'nullable|string|max:255|required_if:has_package,1',
            'units_per_package' => 'nullable|integer|min:1|required_if:has_package,1',
        ]);
        $validated['min_quantity'] = $validated['min_quantity'] ?? 5;
        $validated['has_package'] = (bool) ($validated['has_package'] ?? false);
        
        // Calculate quantity from packages and units if has_package is true
        if ($validated['has_package']) {
            $packages = (int) ($request->input('number_of_packages') ?? 0);
            $singleUnits = (int) ($request->input('number_of_single_units') ?? 0);
            $upp = (int) ($request->input('units_per_package') ?? 1);
            $validated['quantity'] = ($packages * $upp) + $singleUnits;
        } else {
            $validated['quantity'] = (int) ($request->input('quantity') ?? 0);
        }
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }
        
        $product = Product::create($validated);
        ActivityLog::log('product_created', Product::class, $product->id, "إضافة منتج: {$product->name}");
        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:products,barcode,' . $product->id,
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'number_of_packages' => 'nullable|integer|min:0',
            'number_of_single_units' => 'nullable|integer|min:0',
            'min_quantity' => 'nullable|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'production_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:production_date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'has_package' => 'nullable|boolean',
            'package_name' => 'nullable|string|max:255|required_if:has_package,1',
            'units_per_package' => 'nullable|integer|min:1|required_if:has_package,1',
        ]);
        $validated['min_quantity'] = $validated['min_quantity'] ?? 5;
        $validated['has_package'] = (bool) ($validated['has_package'] ?? false);
        
        // Calculate quantity from packages and units if has_package is true
        if ($validated['has_package']) {
            $packages = (int) ($request->input('number_of_packages') ?? 0);
            $singleUnits = (int) ($request->input('number_of_single_units') ?? 0);
            $upp = (int) ($request->input('units_per_package') ?? 1);
            $validated['quantity'] = ($packages * $upp) + $singleUnits;
        } else {
            $validated['quantity'] = (int) ($request->input('quantity') ?? 0);
        }
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }
        
        $product->update($validated);
        ActivityLog::log('product_updated', Product::class, $product->id, "تعديل منتج: {$product->name}");
        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        ActivityLog::log('product_deleted', Product::class, $product->id, "حذف منتج: {$product->name}");
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج بنجاح');
    }
}
