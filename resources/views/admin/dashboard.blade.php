@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<h1 class="page-title">لوحة التحكم</h1>

<h2 style="margin-bottom:1rem">ملخص اليوم</h2>
<div class="grid-2" style="margin-bottom:1rem">
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>مبيعات اليوم</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value stat-value">{{ number_format($todaySales, 2) }}</div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>ربح المبيعات اليوم</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value text-green stat-value">{{ number_format($todayProfit, 2) }}</div>
        <small style="color:#64748b">بعد خصم تكلفة البضاعة</small>
    </div>
    <div class="stat-card">
        <h4>فواتير اليوم</h4>
        <div class="value">{{ number_format($todayInvoices) }}</div>
        <small style="color:#64748b">عدد عمليات البيع المسجلة اليوم</small>
    </div>
    <div class="stat-card">
        <h4>ديون العملاء غير المسددة</h4>
        <div class="value text-red">{{ number_format($totalCustomerDebt, 2) }}</div>
        <small style="color:#64748b">{{ $debtorsCount }} عميل — <a href="{{ route('admin.credits.customers') }}">عرض</a></small>
    </div>
    <div class="stat-card">
        <h4>قيمة المخزون بالتكلفة</h4>
        <div class="value">{{ number_format($inventoryValue, 2) }}</div>
        <small style="color:#64748b">الكمية الحالية × سعر الشراء</small>
    </div>
</div>

<h2 style="margin-bottom:1rem">ملخص الشهر</h2>
<div class="grid-2" style="margin-bottom:2rem">
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>مبيعات الشهر</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value stat-value">{{ number_format($monthSales, 2) }}</div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h4>ربح المبيعات هذا الشهر</h4>
            <button type="button" class="btn metric-toggle" title="إظهار/إخفاء" aria-pressed="false">
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.94 20.94 0 0 1 5.06-6.06"></path><path d="M1 1l22 22"></path></svg>
            </button>
        </div>
        <div class="value text-green stat-value">{{ number_format($monthProfit, 2) }}</div>
    </div>
</div>

<section class="dashboard-alerts" aria-labelledby="dashboardAlertsTitle">
    <div class="dashboard-alerts-heading">
        <div>
            <h2 id="dashboardAlertsTitle">تنبيهات المحل</h2>
            <p>أمور تحتاج متابعة بناءً على حالة المخزون والذمم الحالية.</p>
        </div>
        <span class="alerts-total">
            {{ number_format($lowStockCount + $expiredProductCount + $expiringProductCount + $debtorsCount + $suppliersWithDebtCount) }}
            تنبيه
        </span>
    </div>

    <div class="dashboard-alert-grid">
        <article class="dashboard-alert-card alert-danger-card">
            <header>
                <div>
                    <h3>منتجات منتهية الصلاحية</h3>
                    <p>منتجات منتهية وما زالت في المخزون</p>
                </div>
                <span class="alert-count">{{ number_format($expiredProductCount) }}</span>
            </header>
            @forelse($expiredProducts as $product)
                <div class="alert-list-row">
                    <strong>{{ $product->name }}</strong>
                    <span>{{ number_format($product->quantity) }} بالمخزون</span>
                </div>
            @empty
                <p class="alert-empty">لا توجد منتجات منتهية بالمخزون.</p>
            @endforelse
            @if($expiredProductCount > $expiredProducts->count())
                <a class="alert-more-link" href="{{ route('admin.products.index') }}">عرض المنتجات</a>
            @endif
        </article>

        <article class="dashboard-alert-card alert-warning-card">
            <header>
                <div>
                    <h3>قرب انتهاء الصلاحية</h3>
                    <p>تنتهي خلال 30 يوماً القادمة</p>
                </div>
                <span class="alert-count">{{ number_format($expiringProductCount) }}</span>
            </header>
            @forelse($expiringProducts as $product)
                <div class="alert-list-row">
                    <strong>{{ $product->name }}</strong>
                    <span>{{ $product->expiry_date->format('Y-m-d') }}</span>
                </div>
            @empty
                <p class="alert-empty">لا توجد منتجات قريبة من انتهاء الصلاحية.</p>
            @endforelse
            @if($expiringProductCount > $expiringProducts->count())
                <a class="alert-more-link" href="{{ route('admin.products.index') }}">عرض المنتجات</a>
            @endif
        </article>

        <article class="dashboard-alert-card alert-stock-card">
            <header>
                <div>
                    <h3>مخزون منخفض</h3>
                    <p>وصل إلى الحد الأدنى أو أقل</p>
                </div>
                <span class="alert-count">{{ number_format($lowStockCount) }}</span>
            </header>
            @forelse($lowStockProducts as $product)
                <div class="alert-list-row">
                    <strong>{{ $product->name }}</strong>
                    <span>{{ number_format($product->quantity) }} / {{ number_format($product->min_quantity) }}</span>
                </div>
            @empty
                <p class="alert-empty">لا توجد منتجات مخزونها منخفض.</p>
            @endforelse
            @if($lowStockCount > $lowStockProducts->count())
                <a class="alert-more-link" href="{{ route('admin.products.index') }}">عرض المنتجات</a>
            @endif
        </article>

        <article class="dashboard-alert-card alert-debt-card">
            <header>
                <div>
                    <h3>ديون العملاء</h3>
                    <p>{{ number_format($totalCustomerDebt, 2) }} إجمالي المبالغ المتبقية</p>
                </div>
                <span class="alert-count">{{ number_format($debtorsCount) }}</span>
            </header>
            @forelse($customersWithDebt as $customer)
                <div class="alert-list-row">
                    <strong>{{ $customer->name }}</strong>
                    <span>{{ number_format($customer->total_debt, 2) }}</span>
                </div>
            @empty
                <p class="alert-empty">لا توجد ديون غير مسددة على العملاء.</p>
            @endforelse
            @if($debtorsCount > 0)
                <a class="alert-more-link" href="{{ route('admin.credits.customers') }}">متابعة ديون العملاء</a>
            @endif
        </article>

        <article class="dashboard-alert-card alert-supplier-card">
            <header>
                <div>
                    <h3>مستحقات التجار / الشركات</h3>
                    <p>المبالغ المتبقية للتجار / الشركات</p>
                </div>
                <span class="alert-count">{{ number_format($suppliersWithDebtCount) }}</span>
            </header>
            @forelse($suppliersWithDebt as $supplier)
                <div class="alert-list-row">
                    <strong>{{ $supplier->name }}</strong>
                    <span>{{ number_format($supplier->credit_remaining, 2) }}</span>
                </div>
            @empty
                <p class="alert-empty">لا توجد مستحقات مسجلة للتجار / الشركات.</p>
            @endforelse
            @if($suppliersWithDebtCount > 0)
                <a class="alert-more-link" href="{{ route('admin.suppliers.index') }}">متابعة التجار / الشركات</a>
            @endif
        </article>
    </div>
</section>

<section class="card sales-analysis" aria-labelledby="salesAnalysisTitle">
    <div class="sales-analysis-header">
        <div>
            <h2 id="salesAnalysisTitle">حركة المبيعات</h2>
            <p id="salesChartPeriod" class="sales-chart-subtitle"></p>
        </div>
        <div class="sales-period-controls" role="group" aria-label="الفترة الزمنية للرسم البياني">
            <button type="button" class="btn sales-period-button" data-period="today" aria-pressed="false">اليوم</button>
            <button type="button" class="btn sales-period-button" data-period="week" aria-pressed="true">آخر 7 أيام</button>
            <button type="button" class="btn sales-period-button" data-period="month" aria-pressed="false">هذا الشهر</button>
        </div>
    </div>
    <div class="sales-comparison">
        <div>
            <span class="sales-comparison-label" id="salesCurrentLabel"></span>
            <strong id="salesCurrentTotal"></strong>
        </div>
        <div>
            <span class="sales-comparison-label" id="salesPreviousLabel"></span>
            <strong id="salesPreviousTotal"></strong>
        </div>
        <div class="sales-trend" id="salesTrend" aria-live="polite"></div>
    </div>
    <div class="sales-chart-scroll">
        <svg id="salesChart" class="sales-chart" viewBox="0 0 900 340" role="img"></svg>
    </div>
    <div class="sales-chart-legend">
        <span><i class="legend-current"></i><span id="salesCurrentLegend"></span></span>
        <span><i class="legend-previous"></i><span id="salesPreviousLegend"></span></span>
    </div>
</section>

<section class="card profitability-analysis" aria-labelledby="profitabilityTitle">
    <div class="sales-analysis-header">
        <div>
            <h2 id="profitabilityTitle">تحليل الربحية</h2>
            <p id="profitabilityPeriod" class="sales-chart-subtitle">اليوم</p>
        </div>
        <div class="sales-period-controls" role="group" aria-label="فترة تحليل الربحية">
            <button type="button" class="btn profit-period-button" data-period="today" aria-pressed="true">اليوم</button>
            <button type="button" class="btn profit-period-button" data-period="week" aria-pressed="false">آخر 7 أيام</button>
            <button type="button" class="btn profit-period-button" data-period="month" aria-pressed="false">هذا الشهر</button>
        </div>
    </div>

    <div class="profit-chart" id="profitChart">
        <div class="profit-chart-row" data-metric="revenue">
            <div class="profit-chart-label"><span>قيمة المبيعات</span><strong></strong></div>
            <div class="profit-chart-track"><span class="profit-chart-fill revenue-fill"></span></div>
        </div>
        <div class="profit-chart-row" data-metric="cost">
            <div class="profit-chart-label"><span>تكلفة البضاعة المباعة</span><strong></strong></div>
            <div class="profit-chart-track"><span class="profit-chart-fill cost-fill"></span></div>
        </div>
        <div class="profit-chart-row" data-metric="gross_profit">
            <div class="profit-chart-label"><span>إجمالي ربح المبيعات</span><strong></strong></div>
            <div class="profit-chart-track"><span class="profit-chart-fill profit-fill"></span></div>
        </div>
    </div>

</section>

<section class="product-activity" aria-labelledby="productActivityTitle">
    <div class="product-section-heading">
        <div>
            <h2 id="productActivityTitle">حركة المنتجات هذا الشهر</h2>
            <p>أداء المنتجات وقيمة المخزون غير المتحرك</p>
        </div>
        <span class="product-period-badge">الشهر الحالي</span>
    </div>

    @php
        $maxUnitsSold = max((float) $topProducts->max('total_sold'), 1);
        $maxProductProfit = max((float) $topProfitProducts->max('total_profit'), 1);
    @endphp

    <div class="product-ranking-grid">
        <article class="product-ranking-card">
            <header class="product-card-heading">
                <span class="product-heading-icon sales-icon" aria-hidden="true">↗</span>
                <div>
                    <h3>الأكثر مبيعاً</h3>
                    <p>مرتبة حسب عدد الوحدات</p>
                </div>
            </header>
            @forelse($topProducts as $index => $product)
                <div class="product-ranking-row">
                    <span class="product-rank">{{ $index + 1 }}</span>
                    <div class="product-ranking-details">
                        <div class="product-ranking-main">
                            <strong>{{ $product->name }}</strong>
                            <span>{{ number_format($product->total_sold) }} وحدة</span>
                        </div>
                        <div class="product-progress-track" role="progressbar"
                             aria-label="نسبة مبيعات {{ $product->name }}"
                             aria-valuemin="0" aria-valuemax="{{ $maxUnitsSold }}"
                             aria-valuenow="{{ $product->total_sold }}">
                            <span class="product-progress-fill sales-fill"
                                  style="width:{{ min(100, (float) $product->total_sold / $maxUnitsSold * 100) }}%"></span>
                        </div>
                        <small>إجمالي المبيعات: {{ number_format($product->total_revenue, 2) }}</small>
                    </div>
                </div>
            @empty
                <div class="product-empty-state">لا توجد مبيعات منتجات خلال هذا الشهر.</div>
            @endforelse
        </article>

        <article class="product-ranking-card">
            <header class="product-card-heading">
                <span class="product-heading-icon profit-icon" aria-hidden="true">✦</span>
                <div>
                    <h3>الأعلى ربحاً</h3>
                    <p>مرتبة حسب إجمالي ربح البيع</p>
                </div>
            </header>
            @forelse($topProfitProducts as $index => $product)
                <div class="product-ranking-row">
                    <span class="product-rank">{{ $index + 1 }}</span>
                    <div class="product-ranking-details">
                        <div class="product-ranking-main">
                            <strong>{{ $product->name }}</strong>
                            <span class="product-profit-value">{{ number_format($product->total_profit, 2) }}</span>
                        </div>
                        <div class="product-progress-track" role="progressbar"
                             aria-label="نسبة ربح {{ $product->name }}"
                             aria-valuemin="0" aria-valuemax="{{ $maxProductProfit }}"
                             aria-valuenow="{{ $product->total_profit }}">
                            <span class="product-progress-fill profit-product-fill"
                                  style="width:{{ min(100, max(0, (float) $product->total_profit) / $maxProductProfit * 100) }}%"></span>
                        </div>
                        <small>{{ number_format($product->total_sold) }} وحدة مباعة</small>
                    </div>
                </div>
            @empty
                <div class="product-empty-state">لا توجد بيانات أرباح منتجات خلال هذا الشهر.</div>
            @endforelse
        </article>
    </div>

    <article class="stagnant-products-card">
        <header class="stagnant-card-heading">
            <span class="stagnant-heading-icon" aria-hidden="true">!</span>
            <div>
                <h3>مؤشر المنتجات الراكدة</h3>
                <p>مخزون لم يُبع خلال آخر 30 يوماً، مع استثناء المنتجات المضافة حديثاً.</p>
            </div>
            <span class="stagnant-count">{{ number_format($stagnantProductCount) }} منتج</span>
        </header>
        @if($stagnantProducts->isNotEmpty())
            <div class="stagnant-products-list">
                @foreach($stagnantProducts as $product)
                    <div class="stagnant-product-row">
                        <div class="stagnant-product-name">
                            <strong>{{ $product->name }}</strong>
                            <small>{{ number_format($product->quantity) }} وحدة بالمخزون</small>
                        </div>
                        <div class="stagnant-stock-value">
                            <small>قيمة المخزون بالتكلفة</small>
                            <strong>{{ number_format($product->quantity * $product->purchase_price, 2) }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($stagnantProductCount > $stagnantProducts->count())
                <p class="stagnant-more-note">
                    يتم عرض {{ $stagnantProducts->count() }} من أصل {{ number_format($stagnantProductCount) }} منتجاً.
                </p>
            @endif
        @else
            <p class="stagnant-empty-state">لا توجد منتجات راكدة حسب معيار آخر 30 يوماً.</p>
        @endif
    </article>
</section>

@endsection

@push('styles')
<style>
    /* Masked metric appearance */
    .metrics-hidden .stat-value { color: transparent !important; filter: blur(4px); text-shadow: 0 0 8px rgba(0,0,0,0.08); }
    .metric-toggle { padding: 0.25rem; min-width: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius:6px }
    .metric-toggle svg { display: inline-block; }
    .metrics-hidden .metric-toggle .eye-open { display: none; }
    .metrics-hidden .metric-toggle .eye-closed { display: inline-block !important; }
    .metric-toggle .eye-closed { display: none; }

    .sales-analysis { margin-bottom: 2rem; }
    .sales-analysis-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; margin-bottom:1.25rem; }
    .sales-analysis-header h2 { font-size:1.2rem; }
    .sales-chart-subtitle { margin-top:.25rem; color:#64748b; font-size:.9rem; }
    .sales-period-controls { display:flex; gap:.4rem; flex-wrap:wrap; }
    .sales-period-button { background:#f1f5f9; color:#334155; }
    .sales-period-button[aria-pressed="true"] { background:#1e293b; color:#fff; }
    .sales-comparison { display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap; margin-bottom:1rem; }
    .sales-comparison > div { display:flex; flex-direction:column; gap:.2rem; }
    .sales-comparison-label { color:#64748b; font-size:.8rem; }
    .sales-comparison strong { font-size:1.1rem; }
    .sales-trend { padding:.35rem .65rem; border-radius:999px; background:#f1f5f9; font-size:.9rem; }
    .sales-trend.increase { background:#dcfce7; color:#166534; }
    .sales-trend.decrease { background:#fee2e2; color:#991b1b; }
    .sales-chart-scroll { width:100%; overflow-x:auto; }
    .sales-chart { display:block; width:100%; min-width:620px; height:auto; }
    .sales-chart .grid-line { stroke:#e2e8f0; stroke-width:1; }
    .sales-chart .axis-label { fill:#64748b; font-size:12px; }
    .sales-chart .current-curve { fill:none; stroke:#22c55e; stroke-width:3; stroke-linecap:round; stroke-linejoin:round; }
    .sales-chart .previous-curve { fill:none; stroke:#94a3b8; stroke-width:3; stroke-linecap:round; stroke-linejoin:round; }
    .sales-chart .current-point { fill:#fff; stroke:#22c55e; stroke-width:3; }
    .sales-chart .previous-point { fill:#fff; stroke:#94a3b8; stroke-width:3; }
    .sales-chart-legend { display:flex; justify-content:center; gap:1.5rem; margin-top:.5rem; color:#475569; font-size:.85rem; }
    .sales-chart-legend > span { display:inline-flex; align-items:center; gap:.4rem; }
    .sales-chart-legend i { width:18px; height:3px; border-radius:999px; }
    .legend-current { background:#22c55e; }
    .legend-previous { background:#94a3b8; }
    .profitability-analysis { margin-bottom:2rem; }
    .profit-chart { display:grid; gap:1.2rem; }
    .profit-chart-row { display:grid; gap:.45rem; }
    .profit-chart-label { display:flex; justify-content:space-between; align-items:center; gap:1rem; }
    .profit-chart-label > span { color:#475569; }
    .profit-chart-label strong { font-variant-numeric:tabular-nums; }
    .profit-chart-track { position:relative; height:16px; overflow:hidden; background:#f1f5f9; border-radius:999px; }
    .profit-chart-track::before { content:""; position:absolute; z-index:1; top:0; bottom:0; left:var(--zero-position, 0%); width:1px; background:#64748b; }
    .profit-chart-fill { position:absolute; top:0; bottom:0; border-radius:999px; transition:left .2s ease,width .2s ease; }
    .revenue-fill { background:#3b82f6; }
    .cost-fill { background:#f59e0b; }
    .profit-fill { background:#22c55e; }
    .profit-fill.loss-fill { background:#ef4444; }
    .product-activity { margin-bottom:2rem; }
    .product-section-heading { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .product-section-heading h2 { font-size:1.2rem; }
    .product-section-heading p, .product-card-heading p, .stagnant-card-heading p { margin-top:.2rem; color:#64748b; font-size:.85rem; }
    .product-period-badge { padding:.35rem .7rem; border:1px solid #dbeafe; border-radius:999px; background:#eff6ff; color:#1d4ed8; font-size:.8rem; white-space:nowrap; }
    .product-ranking-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
    .product-ranking-card, .stagnant-products-card { min-width:0; padding:1.25rem; border:1px solid #e2e8f0; border-radius:12px; background:#fff; box-shadow:0 1px 3px rgba(15,23,42,.05); }
    .product-card-heading { display:flex; align-items:center; gap:.75rem; margin-bottom:.8rem; }
    .product-card-heading h3, .stagnant-card-heading h3 { font-size:1rem; }
    .product-heading-icon { display:grid; width:38px; height:38px; flex:none; place-items:center; border-radius:11px; font-size:1.2rem; font-weight:700; }
    .sales-icon { background:#eff6ff; color:#2563eb; }
    .profit-icon { background:#ecfdf5; color:#059669; }
    .product-ranking-row { display:flex; align-items:flex-start; gap:.7rem; padding:.8rem 0; border-top:1px solid #f1f5f9; }
    .product-rank { display:grid; width:26px; height:26px; flex:none; place-items:center; border-radius:8px; background:#f1f5f9; color:#475569; font-size:.8rem; font-weight:700; }
    .product-ranking-row:first-of-type .product-rank { background:#fef3c7; color:#92400e; }
    .product-ranking-details { min-width:0; flex:1; }
    .product-ranking-main { display:flex; justify-content:space-between; align-items:baseline; gap:.75rem; }
    .product-ranking-main strong { overflow:hidden; color:#1e293b; text-overflow:ellipsis; white-space:nowrap; }
    .product-ranking-main > span { flex:none; color:#475569; font-size:.85rem; font-weight:700; }
    .product-ranking-main > .product-profit-value { color:#059669; }
    .product-progress-track { height:6px; margin:.45rem 0 .3rem; overflow:hidden; border-radius:999px; background:#f1f5f9; }
    .product-progress-fill { display:block; height:100%; border-radius:inherit; }
    .sales-fill { background:linear-gradient(90deg,#60a5fa,#2563eb); }
    .profit-product-fill { background:linear-gradient(90deg,#6ee7b7,#059669); }
    .product-ranking-details small { color:#64748b; font-size:.76rem; }
    .product-empty-state { padding:1.5rem .5rem; color:#94a3b8; text-align:center; }
    .stagnant-products-card { margin-top:1rem; border-color:#fde68a; background:linear-gradient(135deg,#fff 0%,#fffbeb 100%); }
    .stagnant-card-heading { display:flex; align-items:center; gap:.75rem; }
    .stagnant-card-heading > div { min-width:0; flex:1; }
    .stagnant-heading-icon { display:grid; width:38px; height:38px; flex:none; place-items:center; border-radius:11px; background:#fef3c7; color:#b45309; font-size:1.2rem; font-weight:800; }
    .stagnant-count { padding:.35rem .65rem; border-radius:999px; background:#fef3c7; color:#92400e; font-size:.8rem; font-weight:700; white-space:nowrap; }
    .stagnant-products-list { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:.65rem; margin-top:1rem; }
    .stagnant-product-row { display:flex; justify-content:space-between; align-items:center; gap:.75rem; padding:.8rem; border:1px solid #f1f5f9; border-radius:9px; background:rgba(255,255,255,.85); }
    .stagnant-product-name, .stagnant-stock-value { display:flex; min-width:0; flex-direction:column; gap:.15rem; }
    .stagnant-product-name strong { overflow:hidden; color:#334155; text-overflow:ellipsis; white-space:nowrap; }
    .stagnant-product-row small { color:#64748b; font-size:.75rem; }
    .stagnant-stock-value { flex:none; text-align:left; }
    .stagnant-stock-value strong { color:#b45309; font-size:.9rem; }
    .stagnant-more-note { margin-top:.75rem; color:#92400e; font-size:.8rem; text-align:center; }
    .stagnant-empty-state { margin-top:1rem; padding:1rem; border-radius:8px; background:#f0fdf4; color:#166534; text-align:center; }
    .dashboard-alerts { margin-bottom:2rem; }
    .dashboard-alerts-heading { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .dashboard-alerts-heading h2 { font-size:1.2rem; }
    .dashboard-alerts-heading p { margin-top:.2rem; color:#64748b; font-size:.85rem; }
    .alerts-total { padding:.35rem .7rem; border:1px solid #fed7aa; border-radius:999px; background:#fff7ed; color:#9a3412; font-size:.8rem; font-weight:700; white-space:nowrap; }
    .dashboard-alert-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:1rem; }
    .dashboard-alert-card { min-width:0; padding:1.1rem; border:1px solid #e2e8f0; border-right:4px solid #94a3b8; border-radius:10px; background:#fff; box-shadow:0 1px 3px rgba(15,23,42,.05); }
    .dashboard-alert-card > header { display:flex; justify-content:space-between; align-items:flex-start; gap:.75rem; margin-bottom:.65rem; }
    .dashboard-alert-card h3 { color:#1e293b; font-size:.98rem; }
    .dashboard-alert-card header p { margin-top:.2rem; color:#64748b; font-size:.78rem; }
    .alert-count { min-width:32px; padding:.25rem .55rem; border-radius:999px; background:#f1f5f9; color:#334155; font-size:.8rem; font-weight:700; text-align:center; }
    .alert-danger-card { border-right-color:#ef4444; }
    .alert-danger-card .alert-count { background:#fee2e2; color:#991b1b; }
    .alert-warning-card { border-right-color:#f59e0b; }
    .alert-warning-card .alert-count { background:#fef3c7; color:#92400e; }
    .alert-stock-card { border-right-color:#eab308; }
    .alert-stock-card .alert-count { background:#fef9c3; color:#854d0e; }
    .alert-debt-card { border-right-color:#8b5cf6; }
    .alert-debt-card .alert-count { background:#ede9fe; color:#5b21b6; }
    .alert-supplier-card { border-right-color:#3b82f6; }
    .alert-supplier-card .alert-count { background:#dbeafe; color:#1e40af; }
    .alert-list-row { display:flex; justify-content:space-between; align-items:center; gap:.75rem; padding:.6rem 0; border-top:1px solid #f1f5f9; font-size:.85rem; }
    .alert-list-row strong { overflow:hidden; color:#334155; text-overflow:ellipsis; white-space:nowrap; }
    .alert-list-row span { flex:none; color:#64748b; font-variant-numeric:tabular-nums; }
    .alert-empty { padding:.8rem 0 .25rem; color:#94a3b8; font-size:.82rem; }
    .alert-more-link { display:inline-block; margin-top:.65rem; color:#2563eb; font-size:.82rem; font-weight:700; text-decoration:none; }
    .alert-more-link:hover { text-decoration:underline; }
    @media (max-width:640px) {
        .sales-comparison { gap:1rem; }
        .sales-analysis { padding:1rem; }
        .product-ranking-grid { grid-template-columns:1fr; }
        .product-section-heading { align-items:flex-start; }
        .product-ranking-card, .stagnant-products-card { padding:1rem; }
        .stagnant-card-heading { align-items:flex-start; }
        .stagnant-count { font-size:.72rem; }
        .dashboard-alert-grid { grid-template-columns:1fr; }
        .dashboard-alert-card { padding:.95rem; }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const STORAGE_KEY = 'metricsHidden';
    const buttons = document.querySelectorAll('.metric-toggle');
    function setHidden(state){
        document.body.classList.toggle('metrics-hidden', state);
        buttons.forEach(b => b.setAttribute('aria-pressed', state));
        localStorage.setItem(STORAGE_KEY, state ? '1' : '0');
    }
    const stored = localStorage.getItem(STORAGE_KEY) === '1';
    setHidden(stored);
    buttons.forEach(btn => btn.addEventListener('click', function(){
        const now = document.body.classList.contains('metrics-hidden');
        setHidden(!now);
    }));

    const chartData = @json($salesChart);
    const chart = document.getElementById('salesChart');
    const periodButtons = document.querySelectorAll('.sales-period-button');
    const moneyFormatter = new Intl.NumberFormat('ar-EG', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    const svgNamespace = 'http://www.w3.org/2000/svg';

    function addSvgElement(parent, name, attributes, text) {
        const element = document.createElementNS(svgNamespace, name);
        Object.entries(attributes || {}).forEach(([key, value]) => element.setAttribute(key, value));
        if (text !== undefined) element.textContent = text;
        parent.appendChild(element);
        return element;
    }

    function renderSalesChart(period) {
        const data = chartData[period];
        while (chart.firstChild) chart.removeChild(chart.firstChild);

        document.getElementById('salesChartPeriod').textContent = data.comparison_label;
        document.getElementById('salesCurrentLabel').textContent = data.current_label;
        document.getElementById('salesCurrentTotal').textContent = moneyFormatter.format(data.current_total);
        document.getElementById('salesPreviousLabel').textContent = data.previous_label;
        document.getElementById('salesPreviousTotal').textContent = moneyFormatter.format(data.previous_total);
        document.getElementById('salesCurrentLegend').textContent = data.current_label;
        document.getElementById('salesPreviousLegend').textContent = data.previous_label;

        const trend = document.getElementById('salesTrend');
        trend.className = 'sales-trend';
        if (data.change_percent === null) {
            trend.textContent = data.current_total > 0
                ? 'لا توجد مبيعات في الفترة السابقة للمقارنة'
                : 'لا توجد مبيعات في الفترتين';
        } else {
            const change = data.change_percent;
            const roundedChange = Math.abs(change).toFixed(1);
            if (change > 0.05) {
                trend.classList.add('increase');
                trend.textContent = `↑ زيادة ${roundedChange}%`;
            } else if (change < -0.05) {
                trend.classList.add('decrease');
                trend.textContent = `↓ انخفاض ${roundedChange}%`;
            } else {
                trend.textContent = 'ثابت تقريباً';
            }
        }

        periodButtons.forEach(button => {
            button.setAttribute('aria-pressed', button.dataset.period === period ? 'true' : 'false');
        });

        const width = 900;
        const height = 340;
        const margin = { top: 20, right: 24, bottom: 52, left: 76 };
        const plotWidth = width - margin.left - margin.right;
        const plotHeight = height - margin.top - margin.bottom;
        const values = data.current.concat(data.previous);
        const maximum = Math.max(0, ...values);
        const axisMaximum = maximum > 0 ? Math.ceil(maximum / 4) * 4 : 4;
        const tickCount = 4;
        for (let tick = 0; tick <= tickCount; tick++) {
            const value = axisMaximum * tick / tickCount;
            const y = margin.top + plotHeight - (value / axisMaximum) * plotHeight;
            addSvgElement(chart, 'line', {
                x1: margin.left,
                y1: y,
                x2: width - margin.right,
                y2: y,
                class: 'grid-line'
            });
            addSvgElement(chart, 'text', {
                x: margin.left - 10,
                y: y + 4,
                'text-anchor': 'end',
                class: 'axis-label'
            }, moneyFormatter.format(value));
        }

        const pointsFor = values => values.map((value, index) => ({
            x: margin.left + (data.labels.length === 1 ? plotWidth / 2 : plotWidth * index / (data.labels.length - 1)),
            y: margin.top + plotHeight - Number(value || 0) / axisMaximum * plotHeight
        }));
        const drawCurve = (values, seriesLabel, curveClass, pointClass) => {
            const points = pointsFor(values);
            if (points.length === 0) return;

            let path = `M ${points[0].x} ${points[0].y}`;
            for (let index = 0; index < points.length - 1; index++) {
                const start = points[index];
                const end = points[index + 1];
                const previous = points[index - 1] || start;
                const next = points[index + 2] || end;
                const control1 = {
                    x: start.x + (end.x - previous.x) / 6,
                    y: start.y + (end.y - previous.y) / 6
                };
                const control2 = {
                    x: end.x - (next.x - start.x) / 6,
                    y: end.y - (next.y - start.y) / 6
                };
                path += ` C ${control1.x} ${control1.y}, ${control2.x} ${control2.y}, ${end.x} ${end.y}`;
            }
            addSvgElement(chart, 'path', { d: path, class: curveClass });

            points.forEach((point, index) => {
                const label = data.labels[index];
                const value = Number(values[index] || 0);
                const circle = addSvgElement(chart, 'circle', {
                    cx: point.x,
                    cy: point.y,
                    r: 4,
                    class: pointClass
                });
                addSvgElement(circle, 'title', {}, `${seriesLabel} (${label}): ${moneyFormatter.format(value)}`);
            });
        };

        drawCurve(data.previous, data.previous_label, 'previous-curve', 'previous-point');
        drawCurve(data.current, data.current_label, 'current-curve', 'current-point');

        data.labels.forEach((label, index) => {
            const center = margin.left + (data.labels.length === 1 ? plotWidth / 2 : plotWidth * index / (data.labels.length - 1));
            const labelInterval = Math.max(1, Math.ceil(data.labels.length / 10));
            if (index % labelInterval === 0 || index === data.labels.length - 1) {
                addSvgElement(chart, 'text', {
                    x: center,
                    y: height - 18,
                    'text-anchor': 'middle',
                    class: 'axis-label'
                }, label);
            }
        });

        chart.setAttribute('aria-label', data.comparison_label);
    }

    periodButtons.forEach(button => {
        button.addEventListener('click', () => renderSalesChart(button.dataset.period));
    });
    renderSalesChart('week');

    const profitData = @json($profitAnalysis);
    const profitPeriodButtons = document.querySelectorAll('.profit-period-button');
    const profitPeriodLabels = {
        today: 'اليوم',
        week: 'آخر 7 أيام',
        month: 'هذا الشهر'
    };

    function renderProfitAnalysis(period) {
        const values = profitData[period];
        const metrics = ['revenue', 'cost', 'gross_profit'];
        const allValues = metrics.map(metric => Number(values[metric] || 0));
        const minimum = Math.min(0, ...allValues);
        const maximum = Math.max(0, ...allValues);
        const range = maximum - minimum || 1;
        const zeroPosition = (-minimum / range) * 100;

        document.getElementById('profitabilityPeriod').textContent = profitPeriodLabels[period];
        document.querySelectorAll('.profit-chart-track').forEach(track => {
            track.style.setProperty('--zero-position', `${zeroPosition}%`);
        });

        metrics.forEach(metric => {
            const row = document.querySelector(`.profit-chart-row[data-metric="${metric}"]`);
            const value = Number(values[metric] || 0);
            const fill = row.querySelector('.profit-chart-fill');
            const start = value < 0 ? (value - minimum) / range * 100 : zeroPosition;
            const width = Math.abs(value) / range * 100;
            row.querySelector('.profit-chart-label strong').textContent = moneyFormatter.format(value);
            fill.style.left = `${start}%`;
            fill.style.width = `${width}%`;
            fill.classList.toggle('loss-fill', metric === 'gross_profit' && value < 0);
        });

        profitPeriodButtons.forEach(button => {
            button.setAttribute('aria-pressed', button.dataset.period === period ? 'true' : 'false');
        });
    }

    profitPeriodButtons.forEach(button => {
        button.addEventListener('click', () => renderProfitAnalysis(button.dataset.period));
    });
    renderProfitAnalysis('today');
});
</script>
@endpush
