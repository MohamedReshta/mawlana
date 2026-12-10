@extends('layouts.admin')

@section('title', 'تفاصيل الشيفت')

@section('content')
<h1 class="page-title">تفاصيل الشيفت #{{ $shift->id }}</h1>

<div class="card">
    <p><strong>الموظف:</strong> {{ $shift->user->name }}</p>
    <p><strong>وقت الفتح:</strong> {{ $shift->opened_at->format('Y-m-d H:i') }}</p>
    <p><strong>وقت الإغلاق:</strong> {{ $shift->closed_at?->format('Y-m-d H:i') ?? '-' }}</p>
    <p><strong>عدد الفواتير:</strong> {{ $shift->sales_count }}</p>
    <p><strong>إجمالي المبيعات:</strong> {{ number_format($shift->total_sales, 2) }}</p>
    <p><strong>إجمالي الربح:</strong> <span class="text-green">{{ number_format($shift->total_profit, 2) }}</span></p>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">الفواتير</h3>
    @foreach($shift->sales as $sale)
    <div style="border:1px solid #e2e8f0;border-radius:8px;padding:1rem;margin-bottom:1rem">
        <p><strong>فاتورة #{{ $sale->id }}</strong> - {{ $sale->created_at->format('H:i') }} - العميل: {{ $sale->customer?->name ?? '-' }}</p>
        <table>
            <thead><tr><th>المنتج</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th></tr></thead>
            <tbody>
                @foreach($sale->saleItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>إجمالي الفاتورة:</strong> {{ number_format($sale->total, 2) }}</p>
    </div>
    @endforeach
</div>

<a href="{{ route('admin.shifts.index') }}" class="btn btn-secondary">رجوع</a>
@endsection
