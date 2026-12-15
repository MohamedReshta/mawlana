<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - مولانا ماركت</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Tajawal', sans-serif; background: #f1f5f9; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #1e293b; color: white; padding: 1rem; flex-shrink: 0; }
        .sidebar a { display: block; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 0.25rem; }
        .sidebar a:hover { background: #334155; color: white; }
        .sidebar .active { background: #22c55e; color: white; }
        .sidebar h3 { padding: 1rem; color: white; font-size: 1.1rem; }
        .main { flex: 1; padding: 1.5rem; overflow: auto; }
        .page-title { margin-bottom: 1.5rem; font-size: 1.5rem; }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer; font-family: inherit; text-decoration: none; display: inline-block; }
        .btn-primary { background: #22c55e; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-secondary { background: #64748b; color: white; }
        .card { background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 1.5rem; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: right; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; }
        input, select, textarea { padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; width: 100%; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card h4 { color: #64748b; font-size: 0.9rem; }
        .stat-card .value { font-size: 1.5rem; font-weight: 700; }
        .text-red { color: #ef4444; }
        .text-green { color: #22c55e; }
        .alert-success { background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .flex { display: flex; }
        .gap-2 { gap: 0.5rem; }
        .items-center { align-items: center; }
        /* Pagination tweaks: center, button-like appearance, and RTL arrow flip */
        nav[role="navigation"] { display: block; margin-top: 1rem; text-align: center; }
        nav[role="navigation"] .inline-flex { display: inline-flex; vertical-align: middle; }
        nav[role="navigation"] a, nav[role="navigation"] span { margin: 0 4px; padding: 0.35rem 0.6rem; border: 1px solid #e2e8f0; background: #fff; color: #334155; border-radius: 6px; text-decoration: none; }
        nav[role="navigation"] a:hover { background: #f8fafc; }
        nav[role="navigation"] span[aria-current="page"] .inline-flex,
        nav[role="navigation"] span[aria-current="page"] { background: #e6f6ec; color: #065f46; font-weight: 700; }
        html[dir="rtl"] nav[role="navigation"] svg { transform: scaleX(-1); }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <h3>مولانا ماركت</h3>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">لوحة التحكم</a>
        <a href="{{ route('pos.index') }}">نقطة البيع</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">الموظفين</a>
        <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">التجار / الشركات</a>
        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">الزبائن</a>
        <a href="{{ route('admin.credits.index') }}" class="{{ request()->routeIs('admin.credits.*') ? 'active' : '' }}">ديون العملاء</a>
        <a href="{{ route('admin.capital.index') }}" class="{{ request()->routeIs('admin.capital.*') ? 'active' : '' }}">تقييم رأس المال</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">المخزون</a>
        <a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">الجرد</a>
        <a href="{{ route('admin.returns.index') }}" class="{{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">المرتجعات</a>
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">التقارير</a>
        <a href="{{ route('admin.shifts.index') }}" class="{{ request()->routeIs('admin.shifts.*') ? 'active' : '' }}">الشيفتات</a>
        <a href="{{ route('admin.activity-logs.index') }}" class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">سجل النشاطات</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" style="color:#f87171">تسجيل خروج</a>
    </aside>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    <main class="main">
        @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
