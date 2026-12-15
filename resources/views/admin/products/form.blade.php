@extends('layouts.admin')

@section('title', $product->exists ? 'تعديل منتج' : 'إضافة منتج')

@section('content')
<h1 class="page-title">{{ $product->exists ? 'تعديل منتج' : 'إضافة منتج' }}</h1>

<div class="card" style="max-width:600px">
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @if($product->exists) @method('PUT') @endif
        <div class="form-group">
            <label>اسم المنتج</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="form-group">
            <label>الباركود</label>
            <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" required>
        </div>
        <div class="form-group">
            <label>سعر الشراء</label>
            <input type="number" name="purchase_price" step="0.01" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}">
        </div>
        <div class="form-group">
            <label>سعر البيع</label>
            <input type="number" name="sale_price" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" required>
        </div>
        <div id="quantityFieldsWrapper" style="display:block">
            <div class="form-group">
                <label>عدد التغليفات</label>
                <input type="number" id="numbPackages" name="number_of_packages" value="{{ old('number_of_packages', 0) }}" min="0">
            </div>
            <div class="form-group">
                <label>عدد القطع الفردية</label>
                <input type="number" id="numbSingleUnits" name="number_of_single_units" value="{{ old('number_of_single_units', 0) }}" min="0">
            </div>
            <input type="hidden" name="quantity" id="calculatedQuantity" value="{{ old('quantity', $product->quantity ?? 0) }}">
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                <input type="checkbox" id="hasPackageCheckbox" name="has_package" value="1" {{ old('has_package', $product->has_package ?? false) ? 'checked' : '' }} style="cursor:pointer">
                <span>هل المنتج يحتوي علي تغليف؟</span>
            </label>
        </div>
        <div id="packageFields" style="display:{{ old('has_package', $product->has_package ?? false) ? 'block' : 'none' }};border:1px solid #e0e0e0;padding:1rem;border-radius:6px;background:#f9f9f9;margin-bottom:1rem">
            <div class="form-group">
                <label>اسم التغليف (مثل: کرتونة، باكت، شرنك)</label>
                <input type="text" name="package_name" value="{{ old('package_name', $product->package_name ?? '') }}" placeholder="مثال: كرتونة">
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:0.5rem;">
                    <span>عدد الوحدات في التغليف</span>
                    <span title="كم عدد الوحدات (قطع) داخل وحدة التغليف الواحدة. مثال: إذا كانت الكرتونة تحتوي 24 عبوة، اكتب 24." style="cursor:help;color:#6b7280;font-size:0.95rem">(?)</span>
                </label>
                <input type="number" name="units_per_package" value="{{ old('units_per_package', $product->units_per_package ?? 1) }}" min="1" placeholder="مثال: 24">
                <small style="display:block;margin-top:0.4rem;color:#6b7280">ملاحظة: هذه القيمة تستخدم لتحويل عدد التغليفات إلى وحدات عند إضافة المخزون.</small>
                @error('units_per_package') <span class="error" style="color:#dc2626;display:block;margin-top:0.25rem">{{ $message }}</span> @enderror
            </div>
            <div id="packagePreview" style="margin-top:0.5rem; font-weight:600; color:#0f172a; display:{{ old('has_package', $product->has_package ?? false) ? 'block' : 'none' }}">
                <span id="packagePreviewText">
                    @if(old('has_package', $product->has_package ?? false) && ($product->units_per_package ?? 0) > 0)
                        @php
                            $qty = old('quantity', $product->quantity ?? 0);
                            $upp = $product->units_per_package ?? 0;
                            $pkg = $upp > 0 ? intdiv($qty, $upp) : 0;
                            $rem = $upp > 0 ? $qty % $upp : $qty;
                        @endphp
                        {{ $pkg }} {{ $product->package_name ?? 'package' }} + {{ $rem }} piece
                    @else
                        -
                    @endif
                </span>
            </div>
        </div>
        <div class="form-group">
            <label>الحد الأدنى (تنبيه)</label>
            <input type="number" name="min_quantity" value="{{ old('min_quantity', $product->min_quantity ?? 5) }}">
        </div>
        <div class="form-group">
            <label>التاجر / الشركة</label>
            <select name="supplier_id">
                <option value="">-- بدون --</option>
                @foreach($suppliers as $s)
                <option value="{{ $s->id }}" {{ old('supplier_id', $product->supplier_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="productionDate">تاريخ الإنتاج (اختياري)</label>
            <input id="productionDate" type="date" name="production_date" value="{{ old('production_date', $product->production_date?->format('Y-m-d')) }}">
            <small style="display:block;margin-top:.35rem;color:#64748b">تاريخ تصنيع المنتج المطبوع على العبوة.</small>
            @error('production_date')
                <span class="error" style="color:#dc2626;display:block;margin-top:.25rem">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="expiryDate">تاريخ انتهاء الصلاحية (اختياري)</label>
            <input id="expiryDate" type="date" name="expiry_date" value="{{ old('expiry_date', $product->expiry_date?->format('Y-m-d')) }}">
            <small style="display:block;margin-top:.35rem;color:#64748b">آخر تاريخ يُنصح باستخدام المنتج قبله. لا يمكن أن يسبق تاريخ الإنتاج.</small>
            @error('expiry_date')
                <span class="error" style="color:#dc2626;display:block;margin-top:.25rem">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label>صورة المنتج (اختياري)</label>
            <input type="file" name="image" accept="image/*" style="padding:0.5rem;border:1px solid #ddd;border-radius:4px">
            @if($product->exists && $product->image)
                <p style="margin-top:0.5rem;font-size:0.9rem">الصورة الحالية:</p>
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" style="max-width:150px;margin-top:0.5rem;border-radius:4px">
            @endif
            @error('image')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex gap-2" style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('hasPackageCheckbox');
    const packageFields = document.getElementById('packageFields');
    const quantityWrapper = document.getElementById('quantityFieldsWrapper');
    const packagesInput = document.getElementById('numbPackages');
    const singleUnitsInput = document.getElementById('numbSingleUnits');
    const calculatedQuantityInput = document.getElementById('calculatedQuantity');
    const unitsInput = document.querySelector('input[name="units_per_package"]');
    const pnameInput = document.querySelector('input[name="package_name"]');
    const previewDiv = document.getElementById('packagePreview');
    const previewText = document.getElementById('packagePreviewText');

    function calculateAndUpdateQuantity() {
        const packages = parseInt(packagesInput?.value || '0', 10) || 0;
        const singleUnits = parseInt(singleUnitsInput?.value || '0', 10) || 0;
        const upp = parseInt(unitsInput?.value || '0', 10) || 0;
        
        // Calculate total quantity: (packages * units_per_package) + single_units
        const totalQuantity = (packages * upp) + singleUnits;
        calculatedQuantityInput.value = totalQuantity;
        
        updatePreview();
    }

    function updatePreview() {
        const hasPkg = checkbox && checkbox.checked;
        if (!hasPkg) {
            if (previewDiv) previewDiv.style.display = 'none';
            return;
        }
        if (previewDiv) previewDiv.style.display = 'block';

        const packages = parseInt(packagesInput?.value || '0', 10) || 0;
        const singleUnits = parseInt(singleUnitsInput?.value || '0', 10) || 0;
        const upp = parseInt(unitsInput?.value || '0', 10) || 0;
        const pname = (pnameInput?.value || '{{ $product->package_name ?? '' }}').trim() || '{{ $product->package_name ?? 'package' }}';

        if (upp <= 0) {
            previewText.textContent = 'عدد الوحدات في التغليف غير مضبوط';
            return;
        }

        previewText.textContent = `${packages} ${pname} + ${singleUnits} قطعة`;
    }

    function initializeFields() {
        const hasPkg = checkbox && checkbox.checked;
        quantityWrapper.style.display = hasPkg ? 'none' : 'block';
        packageFields.style.display = hasPkg ? 'block' : 'none';
        
        // If editing a product with packaging, decompose quantity into packages and units
        if (hasPkg && packagesInput.value == 0 && singleUnitsInput.value == 0) {
            const totalQty = parseInt(calculatedQuantityInput?.value || '0', 10) || 0;
            const upp = parseInt(unitsInput?.value || '0', 10) || 0;
            if (upp > 0) {
                const pkgs = Math.floor(totalQty / upp);
                const units = totalQty % upp;
                packagesInput.value = pkgs;
                singleUnitsInput.value = units;
            }
        }
        updatePreview();
    }

    if (checkbox) {
        checkbox.addEventListener('change', function() {
            initializeFields();
        });
    }

    [packagesInput, singleUnitsInput, unitsInput, pnameInput].forEach(el => {
        if (el) el.addEventListener('input', calculateAndUpdateQuantity);
    });

    // initialize on page load
    initializeFields();
});
</script>
@endsection
