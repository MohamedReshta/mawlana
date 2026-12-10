@extends('layouts.admin')

@section('title', 'المخزون والجرد')

@section('content')
<style>
    .inventory-mode-selector {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f9fafb;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .mode-option {
        display: flex;
        align-items: center;
        cursor: pointer;
        gap: 0.5rem;
    }

    .mode-option input[type="radio"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .mode-option label {
        cursor: pointer;
        margin: 0;
        font-weight: 500;
        font-size: 1rem;
    }

    .inventory-form {
        display: none;
    }

    .inventory-form.active {
        display: block;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1rem;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .quantity-info {
        background: #f3f4f6;
        padding: 1rem;
        border-radius: 6px;
        margin-top: 0.5rem;
    }

    .quantity-info p {
        margin: 0.5rem 0;
        font-size: 0.95rem;
    }

    .difference-display {
        font-weight: bold;
        font-size: 1.2rem;
        padding: 0.75rem;
        border-radius: 6px;
        text-align: center;
        margin-top: 0.5rem;
    }

    .difference-display.negative {
        color: #dc2626;
        background: #fee2e2;
        border-left: 4px solid #dc2626;
    }

    .difference-display.positive {
        color: #2563eb;
        background: #dbeafe;
        border-left: 4px solid #2563eb;
    }

    .difference-display.zero {
        color: #16a34a;
        background: #dcfce7;
        border-left: 4px solid #16a34a;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
    }

    .inventory-table thead {
        background: #f3f4f6;
    }

    .inventory-table th {
        padding: 1rem;
        text-align: right;
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
    }

    .inventory-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .inventory-table input[type="number"] {
        width: 120px;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 4px;
    }

    .diff-cell {
        font-weight: bold;
        text-align: center;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .low-stock-alert {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 1rem;
        border-radius: 6px;
        color: #92400e;
    }

    .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .card h3 {
        margin-top: 0;
        color: #111827;
        font-size: 1.3rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .form-full {
        grid-column: 1 / -1;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .inventory-mode-selector {
            flex-direction: column;
            gap: 1rem;
        }

        .inventory-table input[type="number"] {
            width: 100%;
        }
    }
</style>

<h1 class="page-title">📦 نظام الجرد والمخزون</h1>

<!-- الرسائل -->
@if($errors->any())
    <div style="background:#fee2e2; color:#dc2626; padding:1rem; border-radius:6px; margin-bottom:1rem; border-left:4px solid #dc2626;">
        <strong>❌ خطأ:</strong>
        <ul style="margin:0.5rem 0 0 1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div style="background:#dcfce7; color:#16a34a; padding:1rem; border-radius:6px; margin-bottom:1rem; border-left:4px solid #16a34a;">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('info'))
    <div style="background:#dbeafe; color:#2563eb; padding:1rem; border-radius:6px; margin-bottom:1rem; border-left:4px solid #2563eb;">
        ℹ️ {{ session('info') }}
    </div>
@endif



<!-- اختيار طريقة الجرد -->
<div class="card">
    <h3>🔘 اختر طريقة الجرد</h3>
    <div class="inventory-mode-selector">
        <div class="mode-option">
            <input type="radio" id="mode-single" name="inventory-mode" value="single" checked>
            <label for="mode-single">جرد منتج واحد</label>
        </div>
        <div class="mode-option">
            <input type="radio" id="mode-bulk" name="inventory-mode" value="bulk">
            <label for="mode-bulk">جرد شامل (كل المنتجات)</label>
        </div>
    </div>
</div>

<!-- 📦 جرد منتج واحد -->
<div id="single-form" class="card inventory-form active">
    <h3>📦 جرد منتج واحد</h3>
    <form method="POST" action="{{ route('admin.inventory.adjust-single') }}" class="form-grid">
        @csrf
        
        <div class="form-group">
            <label for="product-select">المنتج <span style="color:red">*</span></label>
            <select id="product-select" name="product_id" required>
                <option value="">-- اختر المنتج --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}"
                        data-quantity="{{ $p->quantity }}"
                        data-has-package="{{ $p->has_package ? 'true' : 'false' }}"
                        data-package-name="{{ $p->package_name ?? '' }}"
                        data-units-per-package="{{ $p->units_per_package ?? 0 }}">
                        {{ $p->name }} (باركود: {{ $p->barcode ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            <small style="color:#6b7280; display:block; margin-top:0.5rem;">أو ابحث عن طريق الباركود أدناه</small>
        </div>

        <div class="form-group">
            <label>🔍 البحث بالباركود</label>
            <input type="text" id="barcode-search" placeholder="ادخل الباركود...">
            <small style="color:#6b7280; display:block; margin-top:0.5rem;">ترك هذا الحقل اختياري</small>
        </div>

        <div class="form-group">
            <label>الكمية المسجلة حاليًا</label>
            <div class="quantity-info" style="background:#e6f2ff;">
                <p>📊 الكمية المسجلة: <strong id="recorded-qty" style="color:#2563eb; font-size:1.2rem;">-</strong></p>
                <small>هذه القيمة تُجلب تلقائيًا</small>
            </div>
        </div>

        <div class="form-group" id="actual-qty-wrapper">
            <label for="actual-qty">الكمية الفعلية <span style="color:red">*</span></label>
            <input type="number" id="actual-qty" name="actual_quantity" placeholder="الكمية اللي عدها" min="0" required>
            <small style="color:#6b7280; display:block; margin-top:0.5rem;">ادخل الكمية اللي انت عدتها فعليًا</small>
        </div>

        <!-- حقول التغليف داخل جرد المنتج الواحد -->
        <div id="inventory-package-fields" style="display:none;border:1px solid #e0e0e0;padding:1rem;border-radius:6px;background:#f9f9f9;margin-bottom:1rem">
            <p style="margin:0 0 0.5rem;color:#6b7280;font-size:0.95rem">
                عدد الوحدات في التغليف:
                <strong id="inventory-package-units">-</strong>
            </p>
            <div class="form-group">
                <label>عدد التغليفات</label>
                <input type="number" id="inventory-packages" name="number_of_packages" min="0" value="0">
            </div>
            <div class="form-group">
                <label>عدد الوحدات الفردية</label>
                <input type="number" id="inventory-single-units" name="number_of_single_units" min="0" value="0">
            </div>
            <input type="hidden" id="computed-actual-qty" name="actual_quantity" value="0">
            <div class="quantity-info">
                <p>إجمالي الوحدات المتوقعة: <strong id="inventory-total-units" style="color:#2563eb; font-size:1.1rem;">-</strong></p>
            </div>
        </div>

        <div class="form-group">
            <label>الفرق</label>
            <div id="difference-display" class="difference-display">-</div>
        </div>

        <div class="form-group form-full">
            <label for="reason">سبب الجرد <span style="color:red">*</span></label>
            <textarea id="reason" name="reason" rows="3" placeholder="مثال: عجز أثناء المراجعة، سرقة، تعفن..." required></textarea>
            <small style="color:#6b7280; display:block; margin-top:0.5rem;">⚠️ حقل إجباري</small>
        </div>

        <div class="form-full" style="text-align: center;">
            <button type="submit" class="btn btn-primary" style="width:100%; padding:1rem; font-size:1.1rem;">
                ✅ تسجيل الجرد
            </button>
        </div>
    </form>
</div>

<!-- 📊 جرد شامل -->
<div id="bulk-form" class="card inventory-form">
    <h3>📊 جرد شامل (كل المنتجات)</h3>
    <form method="POST" action="{{ route('admin.inventory.adjust-bulk') }}" id="bulk-form-element">
        @csrf
        
        <div class="form-group form-full">
            <label for="bulk-reason">سبب الجرد الشامل <span style="color:red">*</span></label>
            <textarea id="bulk-reason" name="reason" rows="2" placeholder="مثال: جرد نهاية الشهر..." required></textarea>
        </div>

        <div style="overflow-x: auto; margin-bottom: 1.5rem;">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th style="width:30%;">المنتج</th>
                        <th style="width:15%;">المسجل</th>
                        <th style="width:15%;">الفعلي</th>
                        <th style="width:15%;">الفرق</th>
                        <th style="width:25%;">ملاحظة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr data-product-id="{{ $p->id }}"
                            data-has-package="{{ $p->has_package ? 'true' : 'false' }}"
                            data-package-name="{{ $p->package_name ?? '' }}"
                            data-units-per-package="{{ $p->units_per_package ?? 0 }}">
                            <td style="font-weight:500;">{{ $p->name }}</td>
                            <td style="text-align:center; background:#f9fafb;">
                                <strong>{{ $p->quantity }}</strong>
                            </td>
                            <td>
                                <input type="hidden" name="inventories[{{ $p->id }}][product_id]" value="{{ $p->id }}">
                                @if($p->has_package && $p->units_per_package)
                                    <div style="display:flex; gap:0.75rem; align-items:flex-start; flex-wrap:wrap;">
                                        <div style="flex-basis:130px;">
                                            <label style="display:block; font-size:0.8rem; color:#6b7280; margin-bottom:0.25rem;">{{ $p->package_name }}</label>
                                            <input type="number" class="bulk-package-qty" data-product-id="{{ $p->id }}" min="0" value="0">
                                        </div>
                                        <div style="flex-basis:130px;">
                                            <label style="display:block; font-size:0.8rem; color:#6b7280; margin-bottom:0.25rem;">قطع مفردة</label>
                                            <input type="number" class="bulk-single-units" data-product-id="{{ $p->id }}" min="0" value="0">
                                        </div>
                                        <input type="hidden" name="inventories[{{ $p->id }}][number_of_packages]" class="bulk-pkg-hidden" data-product-id="{{ $p->id }}" value="0">
                                        <input type="hidden" name="inventories[{{ $p->id }}][number_of_single_units]" class="bulk-units-hidden" data-product-id="{{ $p->id }}" value="0">
                                        <input type="hidden" name="inventories[{{ $p->id }}][actual_quantity]" class="bulk-actual-qty" data-product-id="{{ $p->id }}" data-recorded="{{ $p->quantity }}" value="0">
                                    </div>
                                @else
                                    <input 
                                        type="number" 
                                        name="inventories[{{ $p->id }}][actual_quantity]" 
                                        class="bulk-actual-qty" 
                                        data-product-id="{{ $p->id }}"
                                        data-recorded="{{ $p->quantity }}"
                                        min="0"
                                        placeholder="#"
                                    >
                                @endif
                            </td>
                            <td class="diff-cell">
                                <span class="bulk-diff" data-product-id="{{ $p->id }}">-</span>
                            </td>
                            <td>
                                @if($p->isLowStock())
                                    <span style="color:#f59e0b; font-weight:bold;">⚠️ كمية منخفضة</span>
                                @else
                                    <span style="color:#6b7280;">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="text-align: center;">
            <button type="submit" class="btn btn-primary" style="width:100%; padding:1rem; font-size:1.1rem;">
                💾 حفظ الجرد الشامل
            </button>
        </div>
    </form>
</div>

<!-- تنبيهات الكميات المنخفضة -->
@if($lowStock->count() > 0)
    <div class="card">
        <h3>⚠️ منتجات محتاجة إعادة طلب</h3>
        <div class="low-stock-alert">
            <strong>عدد المنتجات الحرجة:</strong> {{ $lowStock->count() }} منتج
        </div>
        <table class="inventory-table" style="margin-top: 1rem;">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th style="text-align:center;">الكمية الحالية</th>
                    <th style="text-align:center;">الحد الأدنى</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStock as $p)
                    <tr style="background:#fffbeb;">
                        <td>{{ $p->name }}</td>
                        <td style="text-align:center; color:#dc2626; font-weight:bold;">{{ $p->quantity }}</td>
                        <td style="text-align:center;">{{ $p->min_quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<!-- قائمة المنتجات الكاملة -->
<div class="card">
    <h3>📋 قائمة المنتجات الكاملة</h3>
    <table class="inventory-table">
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th style="text-align:center;">الكمية</th>
                <th style="text-align:center;">الحد الأدنى</th>
                <th style="text-align:center;">تنبيه</th>
                <th style="text-align:center;">الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td style="text-align:center;">
                        <strong>{{ $p->quantity }}</strong>
                    </td>
                    <td style="text-align:center;">{{ $p->min_quantity }}</td>
                    <td style="text-align:center;">
                        @if($p->isLowStock())
                            <span style="color:#f59e0b; font-weight:bold;">⚠️ تحذير</span>
                        @else
                            <span style="color:#16a34a; font-weight:bold;">✅ آمن</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($p->isLowStock())
                            <span style="background:#fee2e2; color:#dc2626; padding:0.25rem 0.75rem; border-radius:20px; font-size:0.85rem;">منخفض</span>
                        @else
                            <span style="background:#dcfce7; color:#16a34a; padding:0.25rem 0.75rem; border-radius:20px; font-size:0.85rem;">جيد</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // initialize form fields according to current selection
    const initSelect = document.getElementById('product-select');
    if (initSelect) {
        initSelect.dispatchEvent(new Event('change'));
    }



    // التحويل بين أنماط الجرد
    const modeButtons = document.querySelectorAll('input[name="inventory-mode"]');
    modeButtons.forEach(btn => {
        btn.addEventListener('change', function() {
            document.getElementById('single-form').classList.toggle('active');
            document.getElementById('bulk-form').classList.toggle('active');
        });
    });

    // جرد منتج واحد - حساب الفرق تفاعليًا (guarded)
    if (document.getElementById('product-select')) {
        const productSelect = document.getElementById('product-select');
        const actualQtyWrapper = document.getElementById('actual-qty-wrapper');
        const actualQty = document.getElementById('actual-qty');
        const inventoryPackageFields = document.getElementById('inventory-package-fields');
        const inventoryPackages = document.getElementById('inventory-packages');
        const inventorySingleUnits = document.getElementById('inventory-single-units');
        const computedActualQty = document.getElementById('computed-actual-qty');
        const inventoryTotalUnits = document.getElementById('inventory-total-units');
        const recordedQty = document.getElementById('recorded-qty');
        const diffDisplay = document.getElementById('difference-display');
        const barcodeSearch = document.getElementById('barcode-search');

        function calculateInventoryQty() {
            const packages = parseInt(inventoryPackages.value) || 0;
            const singles = parseInt(inventorySingleUnits.value) || 0;
            const selected = productSelect.options[productSelect.selectedIndex];
            const upp = parseInt(selected?.dataset.unitsPerPackage) || 1;
            const total = (packages * upp) + singles;
            if (computedActualQty) computedActualQty.value = total;
            if (inventoryTotalUnits) inventoryTotalUnits.textContent = total > 0 ? total : '-';
            return total;
        }

        function updateSingleDifference() {
         const recorded = isNaN(parseInt(recordedQty.textContent)) 
             ? 0 
             : parseInt(recordedQty.textContent);
            let actual = 0;
            if (inventoryPackageFields && inventoryPackageFields.style.display !== 'none') {
                actual = calculateInventoryQty();
            } else {
                actual = parseInt(actualQty?.value) || 0;
                if (computedActualQty) computedActualQty.value = actual; // keep hidden updated
            }
            const diff = actual - recorded;

            if (!diffDisplay) return;
            diffDisplay.textContent = diff + (diff >= 0 ? ' ✅' : ' ❌');
            diffDisplay.classList.remove('positive','negative','zero');
            
            if (diff > 0) {
                diffDisplay.classList.add('positive');
            } else if (diff < 0) {
                diffDisplay.classList.add('negative');
            } else {
                diffDisplay.classList.add('zero');
            }
        }

        productSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            if (recordedQty) recordedQty.textContent = selected.dataset.quantity || '-';
            if (barcodeSearch) barcodeSearch.value = '';

            // reset fields
            if (actualQty) actualQty.value = '';
            if (inventoryPackages) inventoryPackages.value = 0;
            if (inventorySingleUnits) inventorySingleUnits.value = 0;
            if (inventoryTotalUnits) inventoryTotalUnits.textContent = '-';
            if (computedActualQty) computedActualQty.value = 0;

            // toggle packaging inputs
            const hasPkg = selected.dataset.hasPackage === 'true' 
                && parseInt(selected.dataset.unitsPerPackage) > 0;
            const packageUnitsSpan = document.getElementById('inventory-package-units');
            if (hasPkg) {
                if (actualQtyWrapper) actualQtyWrapper.style.display = 'none';
                if (actualQty) { actualQty.removeAttribute('required'); actualQty.disabled = true; }
                if (inventoryPackageFields) inventoryPackageFields.style.display = 'block';
                const upp = parseInt(selected.dataset.unitsPerPackage) || 0;
                if (packageUnitsSpan) packageUnitsSpan.textContent = upp > 0 ? upp : '-';
            } else {
                if (actualQtyWrapper) actualQtyWrapper.style.display = 'block';
                if (actualQty) { actualQty.setAttribute('required', 'required'); actualQty.disabled = false; }
                if (inventoryPackageFields) inventoryPackageFields.style.display = 'none';
                if (packageUnitsSpan) packageUnitsSpan.textContent = '-';
            }
            updateSingleDifference();
        });

        if (actualQty) actualQty.addEventListener('input', updateSingleDifference);
        if (inventoryPackages) inventoryPackages.addEventListener('input', updateSingleDifference);
        if (inventorySingleUnits) inventorySingleUnits.addEventListener('input', updateSingleDifference);

        // validate before submitting single-product inventory form
        const singleFormElement = document.querySelector('#single-form form');
        if (singleFormElement) {
            singleFormElement.addEventListener('submit', function(e) {
                const selected = productSelect.options[productSelect.selectedIndex];
        const hasPkg = selected 
            && selected.dataset.hasPackage === 'true'
            && parseInt(selected.dataset.unitsPerPackage) > 0;                if (hasPkg) {
                    const pkgs = parseInt(inventoryPackages.value) || 0;
                    const units = parseInt(inventorySingleUnits.value) || 0;
                    if (pkgs === 0 && units === 0) {
                        alert('يجب إدخال عدد من التغليفات أو وحدات فردية');
                        e.preventDefault();
                        return false;
                    }
                } else {
                    const qty = parseInt(actualQty.value) || 0;
                    if (qty < 0) {
                        alert('الكمية غير صحيحة');
                        e.preventDefault();
                        return false;
                    }
                }
                // ensure computedActualQty is set in hidden field
                if (inventoryPackageFields && inventoryPackageFields.style.display !== 'none') {
                    calculateInventoryQty();
                }
                return true;
            });
            // البحث بالباركود (داخل نفس النطاق ليتم الوصول إلى المتغيّرات المحلية)
            if (barcodeSearch) {
                barcodeSearch.addEventListener('keyup', function(e) {
                    if (e.key === 'Enter' && this.value.trim()) {
                        const barcode = this.value.trim();
                        fetch(`/admin/inventory/barcode/${barcode}`)
                            .then(res => res.json())
                            .then(data => {
                                if (productSelect) productSelect.value = data.id;
                                if (recordedQty) recordedQty.textContent = data.quantity;
                                // trigger change handler to adjust form
                                if (productSelect) productSelect.dispatchEvent(new Event('change'));
                                // focus appropriate input
                                if (data.has_package === true || data.has_package === '1') {
                                    if (inventoryPackages) inventoryPackages.focus();
                                } else {
                                    if (actualQty) actualQty.focus();
                                }
                                updateSingleDifference();
                            })
                            .catch(() => {
                                alert('❌ المنتج غير موجود');
                            });
                    }
                });
            }
        }
    }

    // البحث بالباركود

    // جرد شامل - حساب الفرق تفاعليًا
    const bulkInputs = document.querySelectorAll('.bulk-actual-qty');
    
    function recalcBulkRow(productId) {
        const row = document.querySelector(`tr[data-product-id="${productId}"]`);
        const actualQtyInput = document.querySelector(`.bulk-actual-qty[data-product-id="${productId}"]`);
        if (!row || !actualQtyInput) return;
        
    const hasPkg = row.dataset.hasPackage === 'true' 
        && parseInt(row.dataset.unitsPerPackage) > 0;        
    const recorded = parseInt(actualQtyInput.dataset.recorded) || 0;
        let total = 0;
        
        if (hasPkg) {
            const pkgInput = document.querySelector(`.bulk-package-qty[data-product-id="${productId}"]`);
            const unitsInput = document.querySelector(`.bulk-single-units[data-product-id="${productId}"]`);
            const pkgHidden = document.querySelector(`.bulk-pkg-hidden[data-product-id="${productId}"]`);
            const unitsHidden = document.querySelector(`.bulk-units-hidden[data-product-id="${productId}"]`);
            
            const packages = pkgInput ? (parseInt(pkgInput.value) || 0) : 0;
            const singles = unitsInput ? (parseInt(unitsInput.value) || 0) : 0;
            const upp = parseInt(row.dataset.unitsPerPackage) || 1;
            
            total = (packages * upp) + singles;
            
            // Update hidden inputs
            if (pkgHidden) pkgHidden.value = packages;
            if (unitsHidden) unitsHidden.value = singles;
        } else {
            total = parseInt(actualQtyInput.value) || 0;
        }
        
        // Update hidden actual_quantity
        actualQtyInput.value = total;
        
        // Calculate and display difference
        const diff = total - recorded;
        const diffCell = document.querySelector(`.bulk-diff[data-product-id="${productId}"]`);
        if (diffCell) {
            diffCell.innerHTML = diff + (diff === 0 ? ' ✅' : diff > 0 ? ' 📈' : ' 📉');
            diffCell.style.color = diff > 0 ? '#2563eb' : diff < 0 ? '#dc2626' : '#16a34a';
        }
    }
    
    bulkInputs.forEach(input => {
        input.addEventListener('input', function() {
            recalcBulkRow(this.dataset.productId);
        });
    });
    
    // For packaged products, listen to package and single units inputs
    const bulkPkgInputs = document.querySelectorAll('.bulk-package-qty');
    const bulkUnitsInputs = document.querySelectorAll('.bulk-single-units');
    
    bulkPkgInputs.forEach(inp => {
        inp.addEventListener('input', function() {
            recalcBulkRow(this.dataset.productId);
        });
    });
    
    bulkUnitsInputs.forEach(inp => {
        inp.addEventListener('input', function() {
            recalcBulkRow(this.dataset.productId);
        });
    });
});
</script>
@endsection
