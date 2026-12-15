<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::inStock()
            ->orderBy('name')
            ->limit(40)
            ->get(['id', 'name', 'barcode', 'sale_price', 'purchase_price', 'quantity', 'image']);

        return view('pos.index', compact('products'));
    }

    public function searchProduct(Request $request)
    {
        $query = $request->get('q');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::inStock()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('barcode', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get(['id', 'name', 'barcode', 'sale_price', 'purchase_price', 'quantity', 'image']);

        return response()->json($products);
    }

    public function getProductByBarcode(string $barcode)
    {
        $product = Product::findByBarcode($barcode, inStockOnly: true);

        if (!$product) {
            return response()->json(['error' => 'المنتج غير موجود أو نفذت كميته'], 404);
        }

        return response()->json($product);
    }

    public function completeSale(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required_if:payment_method,credit|nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'payment_method' => 'required|in:cash,card,credit',
            'paid_amount' => 'required_if:payment_method,cash|nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $customer = null;
                if (! empty($validated['customer_name'])) {
                    $customerPhone = $validated['customer_phone'] ?? null;
                    $customer = Customer::firstOrCreate(
                        [
                            'name' => $validated['customer_name'],
                            'phone' => $customerPhone ?: null,
                        ],
                        ['phone' => $customerPhone ?: null]
                    );
                }

                $shift = Shift::findOpenFor();
                if (! $shift) {
                    throw ValidationException::withMessages([
                        'shift' => 'يجب بدء الشيفت وإدخال الرصيد الافتتاحي قبل تسجيل المبيعات.',
                    ]);
                }

                $sale = Sale::create([
                    'user_id' => auth()->id(),
                    'shift_id' => $shift->id,
                    'customer_id' => $customer?->id,
                    'payment_method' => $validated['payment_method'],
                    'total' => 0,
                    'profit' => 0,
                ]);

                $total = 0;
                $profit = 0;

                foreach ($validated['items'] as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    $qty = (int) $item['quantity'];
                    if ($qty > $product->quantity) {
                        throw ValidationException::withMessages([
                            'items' => 'الكمية المطلوبة أكبر من الكمية المتاحة في المخزون.',
                        ]);
                    }

                    $unitPrice = (float) $product->sale_price;
                    $unitCost = (float) $product->purchase_price;
                    $itemTotal = $unitPrice * $qty;
                    $itemProfit = ($unitPrice - $unitCost) * $qty;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'unit_cost' => $unitCost,
                        'total' => $itemTotal,
                        'profit' => $itemProfit,
                    ]);

                    $product->decrement('quantity', $qty);
                    $total += $itemTotal;
                    $profit += $itemProfit;
                }

                if (
                    $validated['payment_method'] === 'cash'
                    && round((float) $validated['paid_amount'] * 100) < round($total * 100)
                ) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'المبلغ المدفوع أقل من إجمالي الفاتورة.',
                    ]);
                }

                $sale->update(['total' => $total, 'profit' => $profit]);

                $shift->increment('total_sales', $total);
                $shift->increment('total_profit', $profit);
                $shift->increment('sales_count');

                if ($validated['payment_method'] === 'credit') {
                    CustomerCredit::createForSale($sale);
                }

                ActivityLog::log(
                    'sale_created',
                    Sale::class,
                    $sale->id,
                    "فاتورة رقم {$sale->id} - إجمالي: {$total} - الدفع: {$validated['payment_method']}"
                );

                return [
                    'success' => true,
                    'sale_id' => $sale->id,
                    'redirect' => route('pos.receipt', $sale->id),
                ];
            });

            return response()->json($result);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل تسجيل الفاتورة: ' . $e->getMessage(),
                'errors' => ['general' => $e->getMessage()],
            ], 422);
        }
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['saleItems.product', 'user', 'customer']);

        return view('pos.receipt', compact('sale'));
    }
}
