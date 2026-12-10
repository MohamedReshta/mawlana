@extends('layouts.admin')

@section('title', 'الموردين')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">الموردين</h1>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">إضافة مورد</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>اسم المورد</th><th>الهاتف</th><th>المبلغ الكلي</th><th>المتبقي/الدين</th><th>إجراءات</th></tr></thead>
        <tbody>
            @foreach($suppliers as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->phone ?? '-' }}</td>
                <td>{{ number_format($s->credit_given, 2) }}</td>
                <td>
                    @if($s->credit_remaining > 0)
                        <span class="text-red">{{ number_format($s->credit_remaining, 2) }} 🔴</span>
                    @else
                        <span class="text-green">0 🟢</span>
                    @endif
                </td>
                <td>
                    @if($s->credit_remaining > 0)
                    <button type="button" onclick="openPaymentModal({{ $s->id }}, '{{ $s->name }}')" class="btn btn-primary" style="padding:0.25rem 0.5rem">إضافة دفعة</button>
                    @endif
                    <a href="{{ route('admin.suppliers.edit', $s) }}" class="btn btn-secondary" style="padding:0.25rem 0.5rem">تعديل</a>
                    <form action="{{ route('admin.suppliers.destroy', $s) }}" method="POST" style="display:inline" onsubmit="return confirm('تأكيد الحذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.5rem">حذف</button>
                    </form>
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
            <div class="form-group">
                <label>المبلغ</label>
                <input type="number" name="amount" step="0.01" required>
            </div>
            <div class="form-group">
                <label>ملاحظات</label>
                <textarea name="notes" rows="2"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">تسجيل</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('paymentModal').style.display='none'">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPaymentModal(id, name) {
    document.getElementById('paymentModal').style.display = 'flex';
    document.getElementById('supplierNameModal').textContent = name;
    document.getElementById('paymentForm').action = '{{ url("/admin/suppliers") }}/' + id + '/payment';
}
</script>
@endsection
