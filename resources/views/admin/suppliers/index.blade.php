@extends('layouts.admin')

@section('title', 'التجار / الشركات')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">التجار / الشركات</h1>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">إضافة تاجر / شركة</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>اسم التاجر / الشركة</th><th>الهاتف</th><th>المستحق حالياً</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
            @foreach($suppliers as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->phone ?? '-' }}</td>
                <td>
                    @if($s->credit_remaining > 0)
                        <span class="text-red">{{ number_format($s->credit_remaining, 2) }}</span>
                    @else
                        <span>0.00</span>
                    @endif
                </td>
                <td>
                    @if($s->hasRemainingDebt())
                        <span class="supplier-status supplier-status-due">عليه مستحقات</span>
                    @else
                        <span class="supplier-status supplier-status-clear">✓ خالص</span>
                    @endif
                </td>
                <td>
                    <div class="supplier-actions">
                        <button type="button"
                                onclick="openCreditModal(this)"
                                data-supplier-id="{{ $s->id }}"
                                data-supplier-name="{{ $s->name }}"
                                class="btn btn-primary supplier-action-btn">إضافة مشتريات/مستحقات</button>
                        @if($s->hasRemainingDebt())
                        <button type="button"
                                onclick="openPaymentModal(this)"
                                data-supplier-id="{{ $s->id }}"
                                data-supplier-name="{{ $s->name }}"
                                data-remaining="{{ $s->credit_remaining }}"
                                class="btn btn-secondary supplier-action-btn">تسجيل دفعة</button>
                        @endif
                    <a href="{{ route('admin.suppliers.edit', $s) }}" class="btn btn-secondary" style="padding:0.25rem 0.5rem">تعديل</a>
                    <form action="{{ route('admin.suppliers.destroy', $s) }}" method="POST" style="display:inline" onsubmit="return confirm('تأكيد الحذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.5rem">حذف</button>
                    </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div id="paymentModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center">
    <div class="card" style="max-width:400px;margin:1rem">
        <h3>إضافة دفعة - <span id="supplierNameModal"></span></h3>
        <form action="" method="POST" id="paymentForm">
            @csrf
            <p class="supplier-balance-note">المتبقي على التاجر / الشركة: <strong id="supplierRemainingModal"></strong></p>
            <div class="form-group">
                <label>المبلغ</label>
                <input type="number" name="amount" step="0.01" min="0.01" id="supplierPaymentAmount" required>
            </div>
            <div class="form-group">
                <label>ملاحظات (اختياري)</label>
                <textarea name="notes" rows="2" maxlength="500"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">تسجيل</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('paymentModal').style.display='none'">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<div id="creditModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center">
    <div class="card" style="max-width:420px;width:calc(100% - 2rem);margin:1rem">
        <h3>إضافة مشتريات أو مستحقات - <span id="supplierCreditNameModal"></span></h3>
        <p class="supplier-balance-note">سيُضاف المبلغ إلى الرصيد الحالي دون إنشاء تاجر / شركة جديد.</p>
        <form action="" method="POST" id="creditForm">
            @csrf
            <div class="form-group">
                <label for="supplierCreditAmount">مبلغ المشتريات/المستحقات</label>
                <input type="number" name="amount" id="supplierCreditAmount" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label for="supplierCreditNotes">ملاحظات (اختياري)</label>
                <textarea name="notes" id="supplierCreditNotes" rows="2" maxlength="500"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">إضافة إلى الرصيد</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('creditModal').style.display='none'">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<style>
    .supplier-status { display:inline-block; padding:.3rem .65rem; border-radius:999px; font-size:.82rem; font-weight:700; white-space:nowrap; }
    .supplier-status-clear { background:#dcfce7; color:#166534; }
    .supplier-status-due { background:#fee2e2; color:#991b1b; }
    .supplier-actions { display:flex; flex-wrap:wrap; align-items:center; gap:.4rem; }
    .supplier-action-btn { padding:.3rem .55rem; font-size:.82rem; }
    .supplier-balance-note { margin:.75rem 0; padding:.65rem; border-radius:6px; background:#f8fafc; color:#475569; }
    @media (max-width:700px) {
        .supplier-actions { min-width:190px; }
        .supplier-actions .btn { font-size:.78rem; }
    }
</style>

<script>
function openPaymentModal(button) {
    const id = button.dataset.supplierId;
    const name = button.dataset.supplierName;
    const remaining = parseFloat(button.dataset.remaining);
    document.getElementById('paymentModal').style.display = 'flex';
    document.getElementById('supplierNameModal').textContent = name;
    document.getElementById('supplierRemainingModal').textContent = remaining.toFixed(2);
    document.getElementById('supplierPaymentAmount').max = remaining.toFixed(2);
    document.getElementById('paymentForm').action = '{{ url("/admin/suppliers") }}/' + id + '/payment';
}

function openCreditModal(button) {
    const id = button.dataset.supplierId;
    document.getElementById('creditModal').style.display = 'flex';
    document.getElementById('supplierCreditNameModal').textContent = button.dataset.supplierName;
    document.getElementById('creditForm').action = '{{ url("/admin/suppliers") }}/' + id + '/credit';
}
</script>
@endsection
