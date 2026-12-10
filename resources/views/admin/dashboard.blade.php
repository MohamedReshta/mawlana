@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<h1 class="page-title">لوحة التحكم</h1>

<div class="grid-2" style="margin-bottom:2rem">
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>مبيعات اليوم</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value stat-value">{{ number_format($todaySales, 2) }}</div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>ربح اليوم</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value text-green stat-value">{{ number_format($todayProfit, 2) }}</div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>مبيعات الشهر</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value stat-value">{{ number_format($monthSales, 2) }}</div>
    </div>
    <div class="stat-card">
        <h4>ديون العملاء</h4>
        <div class="value text-red">{{ number_format($totalCustomerDebt ?? 0, 2) }}</div>
        <small style="color:#64748b">{{ $debtorsCount ?? 0 }} عميل — <a href="{{ route('admin.credits.customers') }}">عرض</a></small>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>ربح الشهر</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value text-green stat-value">{{ number_format($monthProfit, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">أكثر المنتجات مبيعاً (هذا الشهر)</h3>
    <table>
        <thead><tr><th>المنتج</th><th>الكمية</th></tr></thead>
        <tbody>
            @forelse($topProducts as $p)
            <tr><td>{{ $p->name }}</td><td>{{ $p->total_sold }}</td></tr>
            @empty
            <tr><td colspan="2">لا توجد بيانات</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($lowStockProducts->count() > 0)
<div class="card">
    <h3 style="margin-bottom:1rem;color:#dc2626">تنبيه: منتجات قاربت على النفاد</h3>
    <table>
        <thead><tr><th>المنتج</th><th>الكمية</th><th>الحد الأدنى</th></tr></thead>
        <tbody>
            @foreach($lowStockProducts as $p)
            <tr><td>{{ $p->name }}</td><td class="text-red">{{ $p->quantity }}</td><td>{{ $p->min_quantity }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@if($suppliersWithDebt->count() > 0)
<div class="card">
    <h3 style="margin-bottom:1rem;color:#dc2626">موردين لديهم دين متبقي</h3>
    <table>
        <thead><tr><th>المورد</th><th>الدين المتبقي</th></tr></thead>
        <tbody>
            @foreach($suppliersWithDebt as $s)
            <tr><td>{{ $s->name }}</td><td class="text-red">{{ number_format($s->credit_remaining, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection

@push('styles')
<style>
    /* Masked metric appearance */
    .metrics-hidden .stat-value { color: transparent !important; filter: blur(4px); text-shadow: 0 0 8px rgba(0,0,0,0.08); }
    .metric-toggle { padding: 0.25rem; min-width: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius:6px }
    .metric-toggle svg { display: inline-block; }
    .metrics-hidden .metric-toggle .eye-open { display: none; }
    .metrics-hidden .metric-toggle .eye-closed { display: inline-block !important; }
    .metric-toggle .eye-closed { display: none; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const STORAGE_KEY = 'metricsHidden';
    const buttons = document.querySelectorAll('.metric-toggle');
    function setHidden(state){
        document.body.classList.toggle('metrics-hidden', state);
        buttons.forEach(b => b.setAttribute('aria-pressed', state));
        localStorage.setItem(STORAGE_KEY, state ? '1' : '0');
    }
    const stored = localStorage.getItem(STORAGE_KEY) === '1';
    setHidden(stored);
    buttons.forEach(btn => btn.addEventListener('click', function(){
        const now = document.body.classList.contains('metrics-hidden');
        setHidden(!now);
    }));
});
</script>
@endpush
