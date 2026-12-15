@extends('layouts.admin')

@section('title', $customer->exists ? 'تعديل عميل' : 'إضافة عميل')

@section('content')
<h1 class="page-title">{{ $customer->exists ? 'تعديل عميل' : 'إضافة عميل' }}</h1>

<div class="card" style="max-width:500px">
    <form method="POST" action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}">
        @csrf
        @if($customer->exists) @method('PUT') @endif
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required maxlength="255">
        </div>
        <div class="form-group">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="50">
        </div>
        <div class="flex gap-2" style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
