@extends('layouts.admin')

@section('title', 'المرتجعات')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">المرتجعات</h1>
    <a href="{{ route('admin.returns.create') }}" class="btn btn-primary">تسجيل مرتجع</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>التاريخ</th><th>المنتج</th><th>الكمية</th><th>المبلغ</th><th>الموظف</th></tr></thead>
        <tbody>
            @foreach($returns as $r)
            <tr>
                <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $r->product->name }}</td>
                <td>{{ $r->quantity }}</td>
                <td>{{ number_format($r->amount, 2) }}</td>
                <td>{{ $r->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $returns->links() }}
</div>
@endsection
