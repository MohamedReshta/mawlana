@extends('layouts.admin')

@section('title', 'الموظفين')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">الموظفين</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">إضافة موظف</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>الاسم</th><th>البريد</th><th>الدور</th><th>إجراءات</th></tr></thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role === 'admin' ? 'أدمن' : 'كاشير' }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-secondary" style="padding:0.25rem 0.5rem">تعديل</a>
                    @if($u->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" style="display:inline" onsubmit="return confirm('تأكيد الحذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.5rem">حذف</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
