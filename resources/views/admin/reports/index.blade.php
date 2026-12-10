@extends('layouts.admin')

@section('title', 'التقارير')

@section('content')
<h1 class="page-title">التقارير</h1>

<form method="GET" class="card" style="margin-bottom:1.5rem;max-width:400px">
    <div class="form-group">
        <label>الفترة</label>
        <select name="period">
            <option value="day" {{ $period === 'day' ? 'selected' : '' }}>يوم</option>
            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>شهر</option>
        </select>
    </div>
    <div class="form-group">
        <label>التاريخ</label>
        <input type="{{ $period === 'day' ? 'date' : 'month' }}" name="date" value="{{ $date }}">
    </div>
    <button type="submit" class="btn btn-primary">عرض</button>
</form>

<div class="grid-2" style="margin-bottom:2rem">
    <div class="stat-card">
        <h4>إجمالي المبيعات</h4>
        <div class="value">{{ number_format($totalSales, 2) }}</div>
    </div>
    <div class="stat-card">
        <h4>إجمالي الربح</h4>
        <div class="value text-green">{{ number_format($totalProfit, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">أكثر المنتجات مبيعاً</h3>
    <table>
        <thead><tr><th>المنتج</th><th>الكمية</th><th>الربح</th></tr></thead>
        <tbody>
            @foreach($topProducts as $p)
            <tr><td>{{ $p->name }}</td><td>{{ $p->total_sold }}</td><td>{{ number_format($p->total_profit ?? 0, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">العملاء الأكثر شراءً</h3>
    <table>
        <thead><tr><th>العميل</th><th>إجمالي المشتريات</th></tr></thead>
        <tbody>
            @foreach($topCustomers as $c)
            <tr><td>{{ $c->name }}</td><td>{{ number_format($c->total_spent ?? 0, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card" style="margin-top:1.5rem">
    <h3 style="margin-bottom:1rem">إعادة طباعة فاتورة</h3>
    <div class="form-inline">
        <input type="number" id="reprintSaleId" class="form-control" placeholder="رقم الفاتورة" />
        <button id="reprintBtn" class="btn btn-secondary">طباعة فاتورة</button>
    </div>
    <div id="reprintMsg" style="margin-top:0.5rem" class="small text-muted"></div>
</div>

@push('scripts')
<script>
document.getElementById('reprintBtn').addEventListener('click', async function(){
    const id = document.getElementById('reprintSaleId').value.trim();
    const msg = document.getElementById('reprintMsg');
    if(!id){ msg.textContent = 'أدخل رقم الفاتورة أولاً'; return; }
    msg.textContent = 'جاري تحميل الفاتورة...';
    try{
        const res = await fetch(`/pos/receipt/${encodeURIComponent(id)}`);
        if(!res.ok){ msg.textContent = 'لم يتم العثور على الفاتورة'; return; }
        const html = await res.text();
        const w = window.open('', '_blank');
        w.document.open();
        w.document.write(html);
        w.document.close();
        w.print();
        msg.textContent = 'تم الإرسال للطابعة';
    }catch(e){ msg.textContent = 'حدث خطأ'; console.error(e); }
});
</script>
@endpush
@endsection
