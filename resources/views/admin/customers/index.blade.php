@extends('layouts.admin')

@section('title', 'الزبائن')

@section('content')
<h1 class="page-title">الزبائن</h1>

<div class="card">
    <table>
        <thead><tr><th>الاسم</th><th>الهاتف</th><th>عدد الفواتير</th><th>إجمالي المصروف</th><th>دين متبقي</th><th>إجمالي الربح</th></tr></thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->phone ?? '-' }}</td>
                <td>{{ $c->sales_count }}</td>
                <td>{{ number_format($c->total_spent ?? 0, 2) }}</td>
                <td>
                    @if(($c->total_debt ?? 0) > 0)
                        <span class="text-red">{{ number_format($c->total_debt, 2) }}</span>
                    @else
                        —
                    @endif
                </td>
                <td class="text-green">{{ number_format($c->total_profit ?? 0, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
