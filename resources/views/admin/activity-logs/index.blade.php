@extends('layouts.admin')

@section('title', 'سجل النشاطات')

@section('content')
<h1 class="page-title">سجل النشاطات</h1>

<div class="card">
    <table>
        <thead><tr><th>التاريخ</th><th>الموظف</th><th>العملية</th><th>التفاصيل</th></tr></thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $log->user?->name ?? '-' }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->details ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $logs->links() }}
</div>
@endsection
