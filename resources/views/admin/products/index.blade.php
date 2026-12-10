@extends('layouts.admin')

@section('title', 'المنتجات')

@section('content')
<div class="flex justify-between items-center" style="margin-bottom:1rem">
    <h1 class="page-title">المنتجات / المخزون</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        إضافة منتج
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>صورة</th>
                <th>الاسم</th>
                <th>الباركود</th>
                <th>سعر الشراء</th>
                <th>سعر البيع</th>
                <th>الكمية</th>
                <th>تنبيه</th>
                <th>إجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($products as $p)
                <tr class="
                    {{ $p->isOutOfStock() ? 'bg-red-100 text-red' : '' }}
                    {{ $p->isLowStock() ? 'bg-yellow-50' : '' }}
                ">
                    {{-- الصورة --}}
                    <td>
                        @if($p->image)
                            <img 
                                src="{{ Storage::url($p->image) }}" 
                                alt="{{ $p->name }}" 
                                style="width:50px;height:50px;object-fit:cover;border-radius:4px"
                            >
                        @else
                            <span style="color:#ccc">--</span>
                        @endif
                    </td>

                    {{-- البيانات --}}
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->barcode }}</td>
                    <td>{{ number_format($p->purchase_price, 2) }}</td>
                    <td>{{ number_format($p->sale_price, 2) }}</td>

                    {{-- الكمية --}}
                    <td>
                        @if($p->has_package)
                            <span title="التغليف: {{ $p->package_name }}">
                                {{ $p->getFormattedStock() }}
                            </span>
                        @else
                            {{ $p->quantity }}
                        @endif
                    </td>

                    {{-- التنبيه --}}
                    <td>
                        @if($p->isOutOfStock())
                            <span class="text-red">نفذت الكمية</span>
                        @elseif($p->isLowStock())
                            <span style="color:orange">قاربت على النفاد</span>
                        @else
                            -
                        @endif
                    </td>

                    {{-- الإجراءات --}}
                    <td>
                        <a href="{{ route('admin.products.edit', $p) }}" 
                           class="btn btn-secondary" 
                           style="padding:0.25rem 0.5rem">
                            تعديل
                        </a>

                        <form action="{{ route('admin.products.destroy', $p) }}" 
                              method="POST" 
                              style="display:inline" 
                              onsubmit="return confirm('تأكيد الحذف؟')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" 
                                    class="btn btn-danger" 
                                    style="padding:0.25rem 0.5rem">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection