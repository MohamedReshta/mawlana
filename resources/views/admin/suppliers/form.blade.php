@extends('layouts.admin')

@section('title', $supplier->exists ? 'تعديل مورد' : 'إضافة مورد')

@section('content')
<h1 class="page-title">{{ $supplier->exists ? 'تعديل مورد' : 'إضافة مورد' }}</h1>

<div class="card" style="max-width:500px">
    <form method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}">
        @csrf
        @if($supplier->exists) @method('PUT') @endif
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required>
        </div>
        <div class="form-group">
            <label>الهاتف</label>
            <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}">
        </div>
        <div class="form-group">
            <label>العنوان</label>
            <textarea name="address" rows="2">{{ old('address', $supplier->address) }}</textarea>
        </div>
        @if(!$supplier->exists)
        <div class="form-group">
            <label>الدين (اختياري)</label>
            <input type="number" name="credit_given" step="0.01" value="{{ old('credit_given', 0) }}">
        </div>
        <div class="form-group">
            <label>المتبقي (اختياري)</label>
            <input type="number" name="credit_remaining" step="0.01" value="{{ old('credit_remaining', 0) }}">
        </div>
        @endif
        <div class="flex gap-2" style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
