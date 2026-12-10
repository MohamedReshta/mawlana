<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة #{{ $sale->id }} - مولانا ماركت</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
            color: #172033;
            font-family: Tahoma, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }

        .receipt {
            width: 100%;
            max-width: 430px;
            margin: 0 auto;
            padding: 24px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, .08);
        }

        .store-header {
            padding-bottom: 16px;
            text-align: center;
            border-bottom: 2px solid #172033;
        }

        .store-name {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .receipt-title {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .invoice-number {
            display: inline-block;
            margin-top: 12px;
            padding: 4px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-weight: 700;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 12px;
            padding: 14px 0;
            border-bottom: 1px dashed #cbd5e1;
        }

        .detail {
            min-width: 0;
        }

        .detail-label {
            display: block;
            color: #64748b;
            font-size: 11px;
        }

        .detail-value {
            display: block;
            overflow-wrap: anywhere;
            font-weight: 600;
        }

        .items {
            width: 100%;
            margin-top: 14px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .items th,
        .items td {
            padding: 7px 3px;
            text-align: right;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }

        .items th {
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .items .product {
            width: 42%;
            overflow-wrap: anywhere;
        }

        .items .quantity {
            width: 13%;
            text-align: center;
        }

        .items .unit-price {
            width: 21%;
            text-align: left;
            white-space: nowrap;
        }

        .items .line-total {
            width: 24%;
            text-align: left;
            white-space: nowrap;
        }

        .totals {
            margin-top: 14px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .grand-total {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 17px;
            font-weight: 700;
        }

        .credit-note {
            margin-top: 10px;
            padding: 7px;
            border: 1px dashed #64748b;
            text-align: center;
            font-weight: 700;
        }

        .receipt-footer {
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
            color: #475569;
            text-align: center;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 8px;
            margin: 16px auto 0;
            max-width: 430px;
        }

        .actions a,
        .actions button {
            flex: 1;
            padding: 10px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            font: inherit;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .print-button {
            background: #1e3a5f;
        }

        .new-sale-button {
            background: #15803d;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }

            html,
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
                background: #fff;
                font-size: 11px;
            }

            .receipt {
                width: 80mm;
                max-width: none;
                margin: 0;
                padding: 5mm;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .store-header {
                padding-bottom: 10px;
            }

            .store-name {
                font-size: 19px;
            }

            .details {
                padding: 10px 0;
            }

            .items {
                margin-top: 10px;
            }

            .items th,
            .items td {
                padding: 5px 2px;
            }

            .totals {
                margin-top: 10px;
                padding: 9px;
            }

            .receipt-footer {
                margin-top: 12px;
            }

            .actions {
                display: none !important;
            }

            tr,
            .totals,
            .receipt-footer {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <main>
        <article class="receipt">
            <header class="store-header">
                <h1 class="store-name">مولانا ماركت</h1>
                <p class="receipt-title">فاتورة بيع</p>
                <div class="invoice-number">رقم الفاتورة: {{ $sale->id }}</div>
            </header>

            <section class="details" aria-label="بيانات الفاتورة">
                <div class="detail">
                    <span class="detail-label">التاريخ والوقت</span>
                    <span class="detail-value">{{ $sale->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="detail">
                    <span class="detail-label">الكاشير</span>
                    <span class="detail-value">{{ $sale->user?->name ?? 'غير محدد' }}</span>
                </div>
                <div class="detail">
                    <span class="detail-label">العميل</span>
                    <span class="detail-value">{{ $sale->customer?->name ?? 'عميل عام' }}</span>
                </div>
                @if($sale->customer?->phone)
                    <div class="detail">
                        <span class="detail-label">الهاتف</span>
                        <span class="detail-value">{{ $sale->customer->phone }}</span>
                    </div>
                @endif
                <div class="detail">
                    <span class="detail-label">طريقة الدفع</span>
                    <span class="detail-value">
                        @if($sale->payment_method === 'cash')
                            نقداً
                        @elseif($sale->payment_method === 'credit')
                            آجل
                        @elseif($sale->payment_method === 'card')
                            بطاقة
                        @else
                            {{ $sale->payment_method }}
                        @endif
                    </span>
                </div>
            </section>

            <table class="items">
                <thead>
                    <tr>
                        <th class="product">المنتج</th>
                        <th class="quantity">الكمية</th>
                        <th class="unit-price">السعر</th>
                        <th class="line-total">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sale->saleItems as $item)
                        <tr>
                            <td class="product">{{ $item->product_name ?? $item->product?->name ?? 'منتج محذوف' }}</td>
                            <td class="quantity">{{ $item->quantity }}</td>
                            <td class="unit-price">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="line-total">{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center">لا توجد منتجات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <section class="totals" aria-label="الإجمالي">
                <div class="total-row grand-total">
                    <span>الإجمالي النهائي</span>
                    <span>{{ number_format($sale->total, 2) }}</span>
                </div>
                @if($sale->payment_method === 'credit')
                    <div class="credit-note">المبلغ مستحق - بيع آجل</div>
                @endif
            </section>

            <footer class="receipt-footer">
                شكراً لتسوقكم في مولانا ماركت
            </footer>
        </article>

        <nav class="actions" aria-label="إجراءات الفاتورة">
            <button type="button" class="print-button" onclick="window.print()">طباعة الفاتورة</button>
            <a href="{{ route('pos.index') }}" class="new-sale-button">بيع جديد</a>
        </nav>
    </main>

</body>
</html>
