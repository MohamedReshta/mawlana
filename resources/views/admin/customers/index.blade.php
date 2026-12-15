@extends('layouts.admin')

@section('title', 'الزبائن')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">الزبائن</h1>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">إضافة عميل</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>الاسم</th><th>الهاتف</th><th>عدد الفواتير</th><th>إجمالي المصروف</th><th>دين متبقي</th><th>إجمالي الربح</th><th>إجراءات</th></tr></thead>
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
                <td>
                    <a href="{{ route('admin.customers.edit', $c) }}" class="btn btn-secondary" style="padding:0.25rem 0.5rem">تعديل</a>
                    <form action="{{ route('admin.customers.destroy', $c) }}" method="POST" style="display:inline" onsubmit="return confirm('تأكيد حذف العميل؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.5rem">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
