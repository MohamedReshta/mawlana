@extends('layouts.admin')

@section('title', 'ديون العملاء')

@section('content')
<div class="flex items-center justify-between" style="margin-bottom:1.5rem">
    <h1 class="page-title" style="margin:0">ديون العملاء</h1>
    <div class="flex gap-2">
        <a href="{{ route('admin.credits.customers') }}" class="btn btn-secondary">ملخص المديونين</a>
    </div>
</div>

@if($totalUnpaid > 0)
<div class="stat-card" style="margin-bottom:1rem;border-right:4px solid #ef4444">
    <h4>إجمالي الديون غير المسددة</h4>
    <div class="value text-red">{{ number_format($totalUnpaid, 2) }}</div>
</div>
@endif

<div class="card" style="margin-bottom:1rem">
    <h3 style="margin-bottom:1rem">تسجيل دين يدوي</h3>
    <form action="{{ route('admin.credits.store') }}" method="POST" class="grid-2">
        @csrf
        <div class="form-group">
            <label>العميل</label>
            <select name="customer_id" required>
                <option value="">— اختر عميل —</option>
                @foreach(\App\Models\Customer::orderBy('name')->get() as $c)
                    <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }} @if($c->phone)({{ $c->phone }})@endif</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>المبلغ</label>
            <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required>
        </div>
        <div class="form-group" style="grid-column:1/-1">
            <label>ملاحظات (اختياري)</label>
            <input type="text" name="notes" value="{{ old('notes') }}" maxlength="500">
        </div>
        <div>
            <button type="submit" class="btn btn-primary">تسجيل الدين</button>
        </div>
    </form>
</div>

<div class="flex gap-2" style="margin-bottom:1rem">
    <a href="{{ route('admin.credits.index', ['status' => 'unpaid']) }}" class="btn {{ $status === 'unpaid' ? 'btn-primary' : 'btn-secondary' }}">غير مسدد</a>
    <a href="{{ route('admin.credits.index', ['status' => 'paid']) }}" class="btn {{ $status === 'paid' ? 'btn-primary' : 'btn-secondary' }}">مسدد</a>
    <a href="{{ route('admin.credits.index', ['status' => 'all']) }}" class="btn {{ $status === 'all' ? 'btn-primary' : 'btn-secondary' }}">الكل</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>العميل</th>
                <th>الفاتورة</th>
                <th>الإجمالي</th>
                <th>المدفوع</th>
                <th>المتبقي</th>
                <th>التاريخ</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($credits as $credit)
            <tr>
                <td>{{ $credit->customer->name }}</td>
                <td>
                    @if($credit->sale_id)
                        <a href="{{ route('pos.receipt', $credit->sale_id) }}" target="_blank">#{{ $credit->sale_id }}</a>
                    @else
                        —
                    @endif
                </td>
                <td>{{ number_format($credit->total_amount, 2) }}</td>
                <td class="text-green">{{ number_format($credit->paid_amount, 2) }}</td>
                <td class="{{ $credit->remaining_amount > 0 ? 'text-red' : '' }}">{{ number_format($credit->remaining_amount, 2) }}</td>
                <td>{{ $credit->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    @if($credit->status === 'unpaid' && $credit->remaining_amount > 0)
                    <a href="{{ route('admin.credits.show', $credit) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem">تفاصيل</a>
                    <form action="{{ route('admin.credits.settle', $credit) }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="padding:0.35rem 0.75rem">تسديد كامل</button>
                    </form>
                    @else
                    <a href="{{ route('admin.credits.show', $credit) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem">تفاصيل</a>
                    <span class="text-green">مسدد</span>
                    @endif
                </td>
            </tr>
            @if($credit->notes)
            <tr>
                <td colspan="7" style="font-size:0.9rem;color:#64748b">ملاحظة: {{ $credit->notes }}</td>
            </tr>
            @endif
            @empty
            <tr><td colspan="7" style="text-align:center;color:#64748b">لا توجد سجلات</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:1rem">{{ $credits->links() }}</div>
</div>
@endsection
