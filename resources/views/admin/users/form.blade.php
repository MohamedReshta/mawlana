@extends('layouts.admin')

@section('title', $user->exists ? 'تعديل موظف' : 'إضافة موظف')

@section('content')
<h1 class="page-title">{{ $user->exists ? 'تعديل موظف' : 'إضافة موظف' }}</h1>

<div class="card" style="max-width:500px">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور {{ $user->exists ? '(اتركها فارغة للإبقاء)' : '' }}</label>
            <input type="password" name="password" {{ $user->exists ? '' : 'required' }}>
        </div>
        <div class="form-group">
            <label>تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }}>
        </div>
        <div class="form-group">
            <label>الدور</label>
            <select name="role">
                <option value="cashier" {{ old('role', $user->role) === 'cashier' ? 'selected' : '' }}>كاشير</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>أدمن</option>
            </select>
        </div>
        <div class="flex gap-2" style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
