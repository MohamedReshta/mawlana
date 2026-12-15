<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كشف حساب الديون الحالية - مولانا ماركت</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
            color: #172033;
            font-family: Tahoma, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }
        .statement {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 28px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }
        header { padding-bottom: 16px; border-bottom: 2px solid #172033; text-align: center; }
        h1 { margin: 0; font-size: 24px; }
        h2 { margin: 24px 0 10px; font-size: 18px; }
        .subtitle { margin: 5px 0 0; color: #64748b; }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }
        .summary-item { padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; }
        .label { display: block; color: #64748b; font-size: 12px; }
        .value { display: block; font-size: 17px; font-weight: 700; }
        .transaction {
            margin-top: 16px;
            padding: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .transaction-heading { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        table { width: 100%; margin-top: 12px; border-collapse: collapse; }
        th, td { padding: 9px 8px; border-bottom: 1px solid #e2e8f0; text-align: right; }
        th { background: #f8fafc; }
        .transaction-summary {
            display: flex;
            justify-content: flex-end;
            gap: 22px;
            flex-wrap: wrap;
            margin-top: 12px;
            font-weight: 700;
        }
        .muted, .notes { color: #64748b; }
        .notes { margin: 10px 0 0; white-space: pre-line; }
        .empty { padding: 14px; background: #f8fafc; border-radius: 6px; }
        .actions { display: flex; gap: 10px; max-width: 900px; margin: 16px auto; }
        .actions a, .actions button {
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }
        .print-button { background: #1e3a5f; }
        .back-button { background: #64748b; }
        @media print {
            @page { margin: 12mm; }
            body { padding: 0; background: #fff; }
            .statement { max-width: none; padding: 0; border: 0; border-radius: 0; }
            .actions { display: none !important; }
            tr, .summary-item { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <main>
        <article class="statement">
            <header>
                <h1>مولانا ماركت</h1>
                <p class="subtitle">كشف حساب الديون الحالية</p>
            </header>

            <section class="summary" aria-label="ملخص حساب العميل">
                <div class="summary-item">
                    <span class="label">العميل</span>
                    <span class="value">{{ $customer?->name ?? 'عميل محذوف' }}</span>
                </div>
                @if($customer?->phone)
                <div class="summary-item">
                    <span class="label">الهاتف</span>
                    <span class="value">{{ $customer->phone }}</span>
                </div>
                @endif
                <div class="summary-item">
                    <span class="label">عدد عمليات الدين</span>
                    <span class="value">{{ $credits->count() }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">إجمالي الديون</span>
                    <span class="value">{{ number_format($totalDebt, 2) }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">إجمالي المسدد</span>
                    <span class="value">{{ number_format($totalPaid, 2) }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">الرصيد المتبقي</span>
                    <span class="value">{{ number_format($remainingBalance, 2) }}</span>
                </div>
            </section>

            <h2>الفواتير والديون غير المسددة</h2>
            @forelse($credits as $credit)
                <section class="transaction">
                    <div class="transaction-heading">
                        <strong>
                            @if($credit->sale)
                                فاتورة آجل #{{ $credit->sale->id }}
                            @else
                                دين مسجل يدوياً
                            @endif
                        </strong>
                        <span class="muted">{{ $credit->created_at->format('Y-m-d H:i') }}</span>
                    </div>

                    @if($credit->sale && $credit->sale->saleItems->isNotEmpty())
                        <table>
                            <thead>
                                <tr>
                                    <th>الصنف</th>
                                    <th>الكمية</th>
                                    <th>سعر الوحدة</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($credit->sale->saleItems as $item)
                                <tr>
                                    <td>{{ $item->product_name ?? $item->product?->name ?? 'منتج محذوف' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif($credit->sale)
                        <p class="empty">لا توجد أصناف مسجلة لهذه الفاتورة.</p>
                    @else
                        <p class="muted">لا توجد فاتورة أو أصناف مرتبطة بعملية الدين اليدوية.</p>
                    @endif

                    <div class="transaction-summary">
                        <span>إجمالي الدين: {{ number_format($credit->total_amount, 2) }}</span>
                        <span>المسدد: {{ number_format($credit->paid_amount, 2) }}</span>
                        <span>المتبقي: {{ number_format($credit->remaining_amount, 2) }}</span>
                    </div>

                    @if($credit->notes)
                        <p class="notes">ملاحظة: {{ $credit->notes }}</p>
                    @endif
                </section>
            @empty
                <p class="empty">لا توجد ديون غير مسددة لهذا العميل.</p>
            @endforelse
        </article>

        <nav class="actions" aria-label="إجراءات كشف الحساب">
            <button type="button" class="print-button" onclick="window.print()">طباعة كشف الديون الحالية</button>
            <a href="{{ route('admin.credits.index') }}" class="back-button">العودة إلى ديون العملاء</a>
        </nav>
    </main>
</body>
</html>
