@extends('layouts.admin')

@section('title', 'العملاء المديونين')

@section('content')
<div class="flex items-center justify-between" style="margin-bottom:1.5rem">
    <h1 class="page-title" style="margin:0">العملاء المديونين</h1>
    <a href="{{ route('admin.credits.index') }}" class="btn btn-secondary">كل العمليات</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>العميل</th>
                <th>الهاتف</th>
                <th>عدد الديون</th>
                <th>المبلغ المستحق</th>
                <th>تسديد</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary as $row)
            <tr>
                <td>{{ $row->customer->name }}</td>
                <td>{{ $row->customer->phone ?? '—' }}</td>
                <td>{{ $row->credits_count }}</td>
                <td class="text-red"><strong>{{ number_format($row->total_debt, 2) }}</strong></td>
                <td>
                    <form action="{{ route('admin.credits.pay') }}" method="POST" class="flex gap-2 items-center">
                        @csrf
                        <input type="hidden" name="customer_id" value="{{ $row->customer->id }}">
                        <input type="number" name="amount" step="0.01" min="0.01" max="{{ $row->total_debt }}" placeholder="المبلغ" style="width:120px" required>
                        <button type="submit" class="btn btn-primary" style="padding:0.35rem 0.75rem">تسديد</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#64748b">لا يوجد عملاء مديونين 🎉</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
