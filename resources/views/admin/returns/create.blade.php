@extends('layouts.admin')

@section('title', 'تسجيل مرتجع')

@section('content')
<h1 class="page-title">تسجيل مرتجع</h1>

<div class="card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.returns.store') }}">
        @csrf
        <div class="form-group">
            <label>رقم الفاتورة</label>
            <input type="number" name="sale_id" min="1" required placeholder="مثال: 1">
        </div>
        <div class="form-group">
            <label>المنتج</label>
            <select name="product_id" required>
                <option value="">-- اختر --</option>
                @foreach(\App\Models\Product::orderBy('name')->get() as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>الكمية</label>
            <input type="number" name="quantity" min="1" required>
        </div>
        <div class="form-group">
            <label>السبب (اختياري)</label>
            <textarea name="reason" rows="2"></textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">تسجيل المرتجع</button>
            <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
