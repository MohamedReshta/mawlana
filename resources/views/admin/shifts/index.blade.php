@extends('layouts.admin')

@section('title', 'الشيفتات')

@section('content')
<h1 class="page-title">الشيفتات</h1>

<form method="GET" class="card" style="margin-bottom:1.5rem;max-width:300px">
    <div class="form-group">
        <label>التاريخ</label>
        <input type="date" name="date" value="{{ $date }}">
    </div>
    <button type="submit" class="btn btn-primary">عرض</button>
</form>

<div class="card">
    <h3 style="margin-bottom:1rem">ملخص اليوم - {{ $date }}</h3>
    <table>
        <thead><tr><th>الموظف</th><th>عدد الشيفتات</th><th>عدد الفواتير</th><th>إجمالي المبيعات</th><th>إجمالي الربح</th></tr></thead>
        <tbody>
            @foreach($todaySummary as $row)
            <tr>
                <td>{{ $row['user']->name }}</td>
                <td>{{ $row['shifts_count'] }}</td>
                <td>{{ $row['sales_count'] }}</td>
                <td>{{ number_format($row['total_sales'], 2) }}</td>
                <td class="text-green">{{ number_format($row['total_profit'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem">قائمة الشيفتات</h3>
    <table>
        <thead><tr><th>الموظف</th><th>وقت الفتح</th><th>وقت الإغلاق</th><th>عدد الفواتير</th><th>إجمالي المبيعات</th><th>إجمالي الربح</th><th>الحالة</th><th></th></tr></thead>
        <tbody>
            @foreach($shifts as $s)
            <tr>
                <td>{{ $s->user->name }}</td>
                <td>{{ $s->opened_at->format('Y-m-d H:i') }}</td>
                <td>{{ $s->closed_at?->format('Y-m-d H:i') ?? '-' }}</td>
                <td>{{ $s->sales_count }}</td>
                <td>{{ number_format($s->total_sales, 2) }}</td>
                <td class="text-green">{{ number_format($s->total_profit, 2) }}</td>
                <td>{{ $s->closed_at ? 'مغلق' : 'مفتوح' }}</td>
                <td><a href="{{ route('admin.shifts.show', $s) }}" class="btn btn-secondary" style="padding:0.25rem 0.5rem">تفاصيل</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
