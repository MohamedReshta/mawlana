@extends('layouts.admin')

@section('title', 'تقييم رأس المال')

@section('content')
    <div class="page-title">تقييم رأس المال</div>

    <div class="card">
        <form method="GET" action="{{ route('admin.capital.index') }}">
            <div class="grid-2">
                <div class="form-group">
                    <label>رأس المال الأساسي</label>
                    <input type="number" step="0.01" name="initial_capital" value="{{ old('initial_capital', $initial) }}" />
                </div>
                <div class="form-group items-center" style="align-self:end">
                    <button class="btn btn-secondary" type="submit">حساب</button>
                    <button class="btn btn-primary" formaction="{{ route('admin.capital.store') }}" formmethod="POST">حفظ التقييم</button>
                    @csrf
                </div>
            </div>
        </form>
    </div>

    <div class="grid-2">
        <div class="stat-card card">
            <h4>رأس المال الأساسي</h4>
            <div class="value">{{ number_format($initial, 2) }} ج.م</div>
        </div>
        <div class="stat-card card">
            <h4>قيمة المخزون بالتكلفة</h4>
            <div class="value">{{ number_format($inventoryValue, 2) }} ج.م</div>
        </div>
        <div class="stat-card card">
            <h4>الكاش</h4>
            <div class="value">{{ number_format($cash, 2) }} ج.م</div>
        </div>
        <div class="stat-card card">
            <h4>الشكك (أموال العملاء المستحقة)</h4>
            <div class="value">{{ number_format($customerCredits, 2) }} ج.م</div>
        </div>
        <div class="stat-card card">
            <h4>الديون علينا (الموردين)</h4>
            <div class="value">{{ number_format($supplierDebts, 2) }} ج.م</div>
        </div>
        <div class="stat-card card">
            <h4>المصروفات المحسوبة</h4>
            <div class="value">{{ number_format($expenses, 2) }} ج.م</div>
        </div>
    </div>

    <div class="card">
        <h4>صافي رأس المال الحالي</h4>
        <div class="value" style="font-size:1.4rem">{{ number_format($netCapital, 2) }} ج.م</div>
        <div style="margin-top:0.75rem">
            @if($difference > 0)
                <div class="stat-card" style="background:#ecfdf5;color:#065f46">🟢 رأس المال زاد بمقدار {{ number_format($difference, 2) }} ج.م</div>
            @elseif($difference < 0)
                <div class="stat-card" style="background:#fff1f2;color:#7f1d1d">🔴 رأس المال نقص بمقدار {{ number_format(abs($difference), 2) }} ج.م</div>
            @else
                <div class="stat-card" style="background:#fffbeb;color:#92400e">🟡 رأس المال ثابت</div>
            @endif
        </div>
    </div>

    <div class="card">
        <h4>سجل تقييمات رأس المال</h4>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>رأس المال الأساسي</th>
                    <th>قيمة المخزون</th>
                    <th>الكاش</th>
                    <th>الشكك</th>
                    <th>الديون</th>
                    <th>صافي</th>
                    <th>الفرق</th>
                    <th>المستخدم</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluations as $e)
                    <tr>
                        <td>{{ $e->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ number_format($e->initial_capital,2) }}</td>
                        <td>{{ number_format($e->inventory_value,2) }}</td>
                        <td>{{ number_format($e->cash,2) }}</td>
                        <td>{{ number_format($e->customer_credits,2) }}</td>
                        <td>{{ number_format($e->supplier_debts,2) }}</td>
                        <td>{{ number_format($e->net_capital,2) }}</td>
                        <td>{{ number_format($e->difference,2) }}</td>
                        <td>{{ $e->user_id ? \App\Models\User::find($e->user_id)?->name : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $evaluations->links() }}
    </div>

@endsection
