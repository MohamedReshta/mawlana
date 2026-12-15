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
        @error('period')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>التاريخ</label>
        <input type="{{ $period === 'day' ? 'date' : 'month' }}" name="date" value="{{ $date }}">
        @error('date')<div class="text-danger">{{ $message }}</div>@enderror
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
            @forelse($topProducts as $p)
            <tr><td>{{ $p->name }}</td><td>{{ $p->total_sold }}</td><td>{{ number_format($p->total_profit ?? 0, 2) }}</td></tr>
            @empty
            <tr><td colspan="3" class="text-muted">لا توجد مبيعات في هذه الفترة</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">العملاء الأكثر شراءً</h3>
    <table>
        <thead><tr><th>العميل</th><th>إجمالي المشتريات</th></tr></thead>
        <tbody>
            @forelse($topCustomers as $c)
            <tr><td>{{ $c->name }}</td><td>{{ number_format($c->total_spent ?? 0, 2) }}</td></tr>
            @empty
            <tr><td colspan="2" class="text-muted">لا توجد مشتريات مسجلة لعملاء في هذه الفترة</td></tr>
            @endforelse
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
const reportPeriod = document.querySelector('[name="period"]');
const reportDate = document.querySelector('[name="date"]');
reportPeriod.addEventListener('change', function(){
    const isDay = this.value === 'day';
    const nextType = isDay ? 'date' : 'month';
    if (reportDate.type === nextType) return;

    const currentValue = reportDate.value;
    reportDate.type = nextType;
    reportDate.value = isDay
        ? (/^\d{4}-\d{2}$/.test(currentValue) ? `${currentValue}-01` : '')
        : currentValue.slice(0, 7);
});

document.getElementById('reprintBtn').addEventListener('click', async function(){
    const id = document.getElementById('reprintSaleId').value.trim();
    const msg = document.getElementById('reprintMsg');
    if(!id){ msg.textContent = 'أدخل رقم الفاتورة أولاً'; return; }
    const printWindow = window.open('', '_blank');
    if(!printWindow){ msg.textContent = 'اسمح بفتح النوافذ المنبثقة لإعادة طباعة الفاتورة'; return; }
    msg.textContent = 'جاري تحميل الفاتورة...';
    try{
        const res = await fetch(`/pos/receipt/${encodeURIComponent(id)}`);
        if(!res.ok){
            printWindow.close();
            msg.textContent = 'لم يتم العثور على الفاتورة';
            return;
        }
        const html = await res.text();
        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        msg.textContent = 'تم الإرسال للطابعة';
    }catch(e){
        printWindow.close();
        msg.textContent = 'حدث خطأ أثناء تحميل الفاتورة';
        console.error(e);
    }
});
</script>
@endpush
@endsection
