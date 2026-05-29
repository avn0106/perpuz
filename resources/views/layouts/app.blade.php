<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — BukuHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --primary-light: #eef2ff;
        --success: #059669; --success-light: #ecfdf5;
        --danger: #dc2626;  --danger-light: #fef2f2;
        --warning: #d97706; --warning-light: #fffbeb;
        --info: #0284c7;    --info-light: #e0f2fe;
        --sidebar-w: 256px;
        --header-h: 60px;
        --bg: #f5f6fa;
        --card: #ffffff;
        --border: #e5e7eb;
        --text: #111827;
        --text-muted: #6b7280;
        --radius: 12px;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg);
        color: var(--text);
        display: flex;
        min-height: 100vh;
    }

    /* ═══════════════════════════════════════
       SIDEBAR
    ═══════════════════════════════════════ */
    .sidebar {
        width: var(--sidebar-w);
        background: #1e1b4b;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0; left: 0; bottom: 0;
        z-index: 200;
        transition: transform .3s ease;
    }

    /* Brand */
    .sidebar-brand {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid rgba(255,255,255,.06);
    }
    .brand-icon {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; color: white;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(99,102,241,.45);
    }
    .brand-name { font-size: 16px; font-weight: 800; color: white; letter-spacing: -.3px; }
    .brand-sub  { font-size: 10px; color: #a5b4fc; margin-top: 1px; }

    /* Nav */
    .sidebar-nav { flex: 1; padding: 12px 10px; overflow-y: auto; }
    .sidebar-nav::-webkit-scrollbar { width: 4px; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }

    .nav-label {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .1em; color: #6366f1;
        padding: 10px 10px 4px;
    }

    .nav-item {
        display: flex; align-items: center; gap: 9px;
        padding: 9px 10px; border-radius: 8px;
        color: #a5b4fc; text-decoration: none;
        font-size: 13.5px; font-weight: 500;
        transition: all .2s; margin-bottom: 1px;
    }
    .nav-item:hover { background: rgba(99,102,241,.15); color: white; }
    .nav-item.active {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: white;
        box-shadow: 0 3px 10px rgba(79,70,229,.4);
        font-weight: 600;
    }
    .nav-item i { width: 16px; text-align: center; font-size: 14px; flex-shrink: 0; }
    .nav-badge {
        margin-left: auto;
        background: #f59e0b;
        color: white;
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 10px;
        min-width: 18px;
        text-align: center;
    }

    /* Footer */
    .sidebar-footer {
        padding: 12px 10px;
        border-top: 1px solid rgba(255,255,255,.06);
    }
    .user-card {
        display: flex; align-items: center; gap: 9px;
        padding: 10px;
        background: rgba(255,255,255,.05);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 10px;
        margin-bottom: 6px;
    }
    .user-ava {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: white; flex-shrink: 0;
    }
    .user-name { font-size: 13px; font-weight: 600; color: white; }
    .user-role { font-size: 10px; color: #a5b4fc; }
    .logout-btn {
        display: flex; align-items: center; gap: 8px;
        width: 100%; padding: 8px 10px; border-radius: 8px;
        background: none; border: none; cursor: pointer;
        color: #a5b4fc; font-size: 13px; font-family: inherit;
        transition: all .2s;
    }
    .logout-btn:hover { background: rgba(239,68,68,.12); color: #f87171; }

    /* ═══════════════════════════════════════
       MAIN
    ═══════════════════════════════════════ */
    .main-wrapper {
        margin-left: var(--sidebar-w);
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Topbar */
    .topbar {
        height: var(--header-h);
        background: white;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 24px;
        position: sticky; top: 0; z-index: 100;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }
    .topbar-left { display: flex; align-items: center; gap: 12px; }
    .menu-toggle { display: none; background: none; border: none; font-size: 18px; cursor: pointer; color: var(--text-muted); }
    .page-title { font-size: 16px; font-weight: 700; color: var(--text); }
    .page-breadcrumb { font-size: 12px; color: var(--text-muted); margin-top: 1px; }

    .topbar-right { display: flex; align-items: center; gap: 10px; }
    .topbar-date { font-size: 12px; color: var(--text-muted); }
    .role-chip {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
    }
    .role-chip.admin { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
    .role-chip.staff { background: #f0fdf4; color: #059669; border: 1px solid #a7f3d0; }

    /* Content */
    .content { padding: 24px; flex: 1; }

    /* ═══════════════════════════════════════
       COMPONENTS
    ═══════════════════════════════════════ */

    /* Cards */
    .card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }
    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .card-title { font-size: 15px; font-weight: 700; }
    .card-body  { padding: 20px; }

    /* Stat cards */
    .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
        display: flex; align-items: center; gap: 14px;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
        transition: transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .stat-icon.blue   { background: #eef2ff; color: #4f46e5; }
    .stat-icon.green  { background: #ecfdf5; color: #059669; }
    .stat-icon.yellow { background: #fffbeb; color: #d97706; }
    .stat-icon.red    { background: #fef2f2; color: #dc2626; }
    .stat-value { font-size: 26px; font-weight: 800; line-height: 1; color: var(--text); }
    .stat-label { font-size: 12px; color: var(--text-muted); margin-top: 3px; font-weight: 500; }

    /* Buttons */
    .btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 8px;
        font-size: 13.5px; font-weight: 600;
        border: none; cursor: pointer; text-decoration: none;
        transition: all .2s; white-space: nowrap; font-family: inherit;
    }
    .btn-primary  { background: var(--primary); color: white; }
    .btn-primary:hover  { background: var(--primary-dark); box-shadow: 0 4px 12px rgba(79,70,229,.35); transform: translateY(-1px); }
    .btn-success  { background: var(--success); color: white; }
    .btn-success:hover  { background: #047857; box-shadow: 0 4px 12px rgba(5,150,105,.35); transform: translateY(-1px); }
    .btn-danger   { background: var(--danger); color: white; }
    .btn-danger:hover   { background: #b91c1c; box-shadow: 0 4px 12px rgba(220,38,38,.35); transform: translateY(-1px); }
    .btn-warning  { background: var(--warning); color: white; }
    .btn-warning:hover  { background: #b45309; box-shadow: 0 4px 12px rgba(217,119,6,.35); transform: translateY(-1px); }
    .btn-secondary { background: #f3f4f6; color: var(--text); border: 1px solid var(--border); }
    .btn-secondary:hover { background: #e5e7eb; transform: translateY(-1px); }
    .btn-sm   { padding: 5px 10px; font-size: 12px; }
    .btn-icon { padding: 6px 9px; }

    /* Table */
    .table-wrapper { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    thead th {
        background: #f9fafb; padding: 11px 16px;
        text-align: left; font-weight: 700; font-size: 11px;
        text-transform: uppercase; letter-spacing: .06em;
        color: var(--text-muted); border-bottom: 1px solid var(--border);
    }
    tbody td { padding: 13px 16px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr { transition: background .15s; }
    tbody tr:hover td { background: #fafafa; }

    /* Badges */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 9px; border-radius: 20px;
        font-size: 11.5px; font-weight: 600;
    }
    .badge-success  { background: #ecfdf5; color: #059669; }
    .badge-danger   { background: #fef2f2; color: #dc2626; }
    .badge-warning  { background: #fffbeb; color: #d97706; }
    .badge-info     { background: #e0f2fe; color: #0284c7; }
    .badge-purple   { background: #eef2ff; color: #4f46e5; }
    .badge-secondary{ background: #f3f4f6; color: #6b7280; }

    /* Forms */
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
    .form-control {
        width: 100%; padding: 9px 12px;
        border: 1.5px solid var(--border); border-radius: 8px;
        font-size: 13.5px; font-family: inherit; color: var(--text);
        transition: border-color .2s, box-shadow .2s; background: white;
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,.1); }
    .form-control.is-invalid { border-color: var(--danger); }
    .invalid-feedback { color: var(--danger); font-size: 12px; margin-top: 4px; }
    textarea.form-control { resize: vertical; min-height: 88px; }
    select.form-control { cursor: pointer; }
    .form-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; }

    /* Alerts */
    .alert {
        padding: 12px 16px; border-radius: 9px;
        font-size: 13.5px; margin-bottom: 18px;
        display: flex; align-items: center; gap: 10px;
        animation: alertIn .3s ease;
    }
    @keyframes alertIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
    .alert-success { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .alert-danger  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .alert-warning { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }

    /* Search */
    .search-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .search-input-wrap { position: relative; }
    .search-input-wrap i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; }
    .search-input-wrap .form-control { padding-left: 32px; min-width: 220px; }

    /* Pagination */
    .pagination { display: flex; gap: 4px; align-items: center; justify-content: center; margin-top: 18px; }
    .pagination .page-link { padding: 6px 11px; border-radius: 7px; font-size: 13px; border: 1px solid var(--border); color: var(--text); text-decoration: none; transition: all .2s; }
    .pagination .page-link:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }
    .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); color: white; }
    .pagination .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

    /* Empty */
    .empty-state { text-align: center; padding: 56px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 44px; margin-bottom: 14px; opacity: .3; }
    .empty-state p { font-size: 14px; }

    /* Info grid */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .info-item label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--text-muted); }
    .info-item p { font-size: 14px; margin-top: 3px; font-weight: 500; }

    /* Responsive */
    @media(max-width:1024px){ .stats-grid { grid-template-columns: repeat(2,1fr); } }
    @media(max-width:768px){
        .sidebar { transform: translateX(-100%); }
        .sidebar.open { transform: translateX(0); box-shadow: 4px 0 32px rgba(0,0,0,.3); }
        .main-wrapper { margin-left: 0; }
        .menu-toggle { display: block; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .form-row, .form-row-3 { grid-template-columns: 1fr; }
        .info-grid { grid-template-columns: 1fr; }
        .topbar-date { display: none; }
    }
    @media(max-width:480px){
        .stats-grid { grid-template-columns: 1fr; }
        .content { padding: 14px; }
    }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-book-open"></i></div>
        <div>
            <div class="brand-name">BukuHub</div>
            <div class="brand-sub">Platform Perpustakaan Digital</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <div class="nav-label" style="margin-top:8px">Koleksi</div>
        <a href="{{ route('books.index') }}" class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Buku
        </a>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Kategori
        </a>
        @endif
        <a href="{{ route('reviews.index') }}" class="nav-item {{ request()->routeIs('reviews.*') ? 'active' : '' }}">
            <i class="fas fa-star"></i> Ulasan
            @php $reviewCount = \App\Models\Review::whereDate('created_at', today())->count() @endphp
            @if($reviewCount > 0)
                <span class="nav-badge">{{ $reviewCount }}</span>
            @endif
        </a>

        <div class="nav-label" style="margin-top:8px">Sirkulasi</div>
        <a href="{{ route('members.index') }}" class="nav-item {{ request()->routeIs('members.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Anggota
        </a>
        <a href="{{ route('loans.index') }}" class="nav-item {{ request()->routeIs('loans.index') || request()->routeIs('loans.show') || request()->routeIs('loans.create') ? 'active' : '' }}">
            <i class="fas fa-hand-holding-heart"></i> Peminjaman
        </a>
        <a href="{{ route('loans.approvals') }}" class="nav-item {{ request()->routeIs('loans.approvals') ? 'active' : '' }}">
            <i class="fas fa-clipboard-check"></i> Persetujuan
            @php $pendingCount = \App\Models\Loan::whereIn('status',['pending','return_requested'])->count() @endphp
            @if($pendingCount > 0)
                <span class="nav-badge">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('loans.index', ['status'=>'overdue']) }}" class="nav-item {{ request()->is('loans*') && request('status')==='overdue' ? 'active' : '' }}">
            <i class="fas fa-exclamation-triangle"></i> Keterlambatan
        </a>

        @if(Auth::user()->role === 'admin')
        <div class="nav-label" style="margin-top:8px">Administrasi</div>
        <a href="{{ route('staff.index') }}" class="nav-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i> Manajemen Petugas
        </a>
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="fas fa-users-cog"></i> Semua User
        </a>
        @endif

        <div class="nav-label" style="margin-top:8px">Laporan</div>
        <a href="{{ route('reports.loans') }}" class="nav-item {{ request()->routeIs('reports.loans') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Laporan Peminjaman
        </a>
        <a href="{{ route('reports.books') }}" class="nav-item {{ request()->routeIs('reports.books') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Laporan Buku
        </a>

        <div class="nav-label" style="margin-top:8px">Akun</div>
        <a href="{{ route('profile.password') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fas fa-key"></i> Ganti Password
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-ava">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
            <div style="min-width:0">
                <div class="user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Auth::user()->name }}</div>
                <div class="user-role">{{ Auth::user()->role_label }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <div class="page-title">@yield('page-title','Dashboard')</div>
                <div class="page-breadcrumb">@yield('breadcrumb','BukuHub')</div>
            </div>
        </div>
        <div class="topbar-right">
            @if(Auth::user()->role === 'admin')
                <span class="role-chip admin"><i class="fas fa-shield-alt"></i> Administrator</span>
            @else
                <span class="role-chip staff"><i class="fas fa-user-tie"></i> Staff</span>
            @endif
            <span class="topbar-date">
                <i class="fas fa-calendar-alt"></i>
                {{ \Carbon\Carbon::now()->isoFormat('D MMM Y') }}
            </span>
        </div>
    </header>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-times-circle"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>

<script>
document.addEventListener('click', function(e) {
    const sb = document.getElementById('sidebar');
    if (window.innerWidth <= 768 && sb.classList.contains('open')
        && !sb.contains(e.target) && !e.target.closest('.menu-toggle')) {
        sb.classList.remove('open');
    }
});
</script>
@stack('scripts')
</body>
</html>
