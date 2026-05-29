<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Portal') — BukuHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
        --p:#7c3aed;--pd:#6d28d9;--pl:#f5f3ff;
        --s:#059669;--sl:#ecfdf5;
        --d:#dc2626;--dl:#fef2f2;
        --w:#d97706;--wl:#fffbeb;
        --i:#0284c7;--il:#e0f2fe;
        --bg:#f4f2ff;--card:#fff;--border:#e5e7eb;
        --text:#111827;--muted:#6b7280;--r:12px;--nh:64px;
    }
    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}

    /* ── NAVBAR ── */
    .nav{
        height:var(--nh);background:#fff;
        border-bottom:1px solid var(--border);
        display:flex;align-items:center;justify-content:space-between;
        padding:0 32px;position:sticky;top:0;z-index:100;
        box-shadow:0 2px 12px rgba(124,58,237,.07);
    }
    .nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none}
    .nav-logo{
        width:38px;height:38px;
        background:linear-gradient(135deg,#7c3aed,#a78bfa);
        border-radius:10px;display:flex;align-items:center;justify-content:center;
        font-size:17px;color:#fff;box-shadow:0 4px 12px rgba(124,58,237,.35);
    }
    .nav-title{font-size:17px;font-weight:800;color:var(--text);letter-spacing:-.3px}
    .nav-pill{font-size:10px;font-weight:700;background:var(--pl);color:var(--p);padding:2px 8px;border-radius:10px;border:1px solid #ddd6fe}

    .nav-links{display:flex;align-items:center;gap:2px}
    .nl{
        display:flex;align-items:center;gap:6px;
        padding:7px 13px;border-radius:8px;
        color:var(--muted);text-decoration:none;
        font-size:13.5px;font-weight:500;transition:.2s;
    }
    .nl:hover{background:var(--pl);color:var(--p)}
    .nl.on{background:var(--pl);color:var(--p);font-weight:700}
    .nl i{font-size:13px}
    .nb{background:#f59e0b;color:#fff;font-size:10px;font-weight:700;padding:1px 5px;border-radius:10px}

    .nav-right{display:flex;align-items:center;gap:10px}
    .mpill{
        display:flex;align-items:center;gap:8px;
        padding:6px 14px;background:var(--pl);
        border:1px solid #ddd6fe;border-radius:20px;
    }
    .mava{
        width:28px;height:28px;border-radius:50%;
        background:linear-gradient(135deg,#7c3aed,#a78bfa);
        display:flex;align-items:center;justify-content:center;
        font-size:12px;font-weight:700;color:#fff;flex-shrink:0;
    }
    .mname{font-size:13px;font-weight:700;color:var(--p)}
    .mcode{font-size:10px;color:#8b5cf6}
    .logout-btn{
        display:flex;align-items:center;gap:6px;
        padding:7px 13px;border-radius:8px;
        background:none;border:1.5px solid var(--border);
        color:var(--muted);font-size:13px;cursor:pointer;
        font-family:inherit;transition:.2s;text-decoration:none;
    }
    .logout-btn:hover{border-color:var(--d);color:var(--d);background:var(--dl)}
    .mob-btn{display:none;background:none;border:none;font-size:18px;cursor:pointer;color:var(--muted)}

    /* ── HERO STRIP (opsional per halaman) ── */
    .hero-strip{
        background:linear-gradient(135deg,#4c1d95,#7c3aed,#a78bfa);
        color:#fff;padding:20px 32px;
        display:flex;align-items:center;justify-content:space-between;
    }
    .hero-strip h1{font-size:20px;font-weight:800}
    .hero-strip p{font-size:13px;opacity:.8;margin-top:3px}

    /* ── MAIN ── */
    .main{max-width:1200px;margin:0 auto;padding:28px 24px}

    /* Alerts */
    .alert{padding:12px 16px;border-radius:9px;font-size:13.5px;margin-bottom:18px;display:flex;align-items:center;gap:10px;animation:aIn .3s ease}
    @keyframes aIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
    .alert-success{background:var(--sl);color:var(--s);border:1px solid #a7f3d0}
    .alert-danger {background:var(--dl);color:var(--d);border:1px solid #fecaca}
    .alert-warning{background:var(--wl);color:var(--w);border:1px solid #fde68a}
    .alert-info   {background:var(--pl);color:var(--p);border:1px solid #ddd6fe}

    /* Cards */
    .card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:0 1px 4px rgba(0,0,0,.05);transition:box-shadow .2s}
    .card:hover{box-shadow:0 4px 16px rgba(124,58,237,.08)}
    .card-header{padding:15px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .card-title{font-size:15px;font-weight:700}
    .card-body{padding:20px}

    /* Buttons */
    .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13.5px;font-weight:600;border:none;cursor:pointer;text-decoration:none;transition:.2s;font-family:inherit}
    .btn-primary{background:var(--p);color:#fff}
    .btn-primary:hover{background:var(--pd);box-shadow:0 4px 12px rgba(124,58,237,.35);transform:translateY(-1px)}
    .btn-success{background:var(--s);color:#fff}
    .btn-success:hover{background:#047857;transform:translateY(-1px)}
    .btn-danger{background:var(--d);color:#fff}
    .btn-danger:hover{background:#b91c1c;transform:translateY(-1px)}
    .btn-outline{background:#fff;border:1.5px solid var(--border);color:var(--text)}
    .btn-outline:hover{background:#f9fafb;transform:translateY(-1px)}
    .btn-sm{padding:5px 10px;font-size:12px}
    .btn-icon{padding:6px 9px}

    /* Badges */
    .badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;font-size:11.5px;font-weight:600}
    .badge-success {background:var(--sl);color:var(--s)}
    .badge-danger  {background:var(--dl);color:var(--d)}
    .badge-warning {background:var(--wl);color:var(--w)}
    .badge-info    {background:var(--il);color:var(--i)}
    .badge-purple  {background:var(--pl);color:var(--p)}
    .badge-secondary{background:#f3f4f6;color:#6b7280}

    /* Forms */
    .form-group{margin-bottom:16px}
    .form-label{display:block;font-size:13px;font-weight:600;margin-bottom:5px;color:#374151}
    .form-control{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13.5px;font-family:inherit;color:var(--text);transition:.2s;background:#fff}
    .form-control:focus{outline:none;border-color:var(--p);box-shadow:0 0 0 3px rgba(124,58,237,.1)}
    .form-control.is-invalid{border-color:var(--d)}
    .invalid-feedback{color:var(--d);font-size:12px;margin-top:4px}
    textarea.form-control{resize:vertical;min-height:80px}

    /* Table */
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;font-size:13.5px}
    thead th{background:#f9fafb;padding:11px 16px;text-align:left;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);border-bottom:1px solid var(--border)}
    tbody td{padding:13px 16px;border-bottom:1px solid #f3f4f6;vertical-align:middle}
    tbody tr:last-child td{border-bottom:none}
    tbody tr:hover td{background:#fafafa}

    /* Pagination */
    .pagination{display:flex;gap:4px;align-items:center;justify-content:center;margin-top:18px}
    .pagination .page-link{padding:6px 11px;border-radius:7px;font-size:13px;border:1px solid var(--border);color:var(--text);text-decoration:none;transition:.2s}
    .pagination .page-link:hover{background:var(--pl);border-color:var(--p);color:var(--p)}
    .pagination .page-item.active .page-link{background:var(--p);border-color:var(--p);color:#fff}
    .pagination .page-item.disabled .page-link{opacity:.4;pointer-events:none}

    /* Empty */
    .empty-state{text-align:center;padding:50px 20px;color:var(--muted)}
    .empty-state i{font-size:42px;margin-bottom:12px;opacity:.3}
    .empty-state p{font-size:14px}

    /* Mobile */
    @media(max-width:768px){
        .nav{padding:0 16px}
        .nav-links{display:none}
        .nav-links.open{display:flex;flex-direction:column;position:absolute;top:var(--nh);left:0;right:0;background:#fff;border-bottom:1px solid var(--border);padding:10px;gap:2px;z-index:99}
        .mob-btn{display:block}
        .main{padding:16px}
        .mcode{display:none}
    }
    </style>
    @stack('styles')
</head>
<body>

<nav class="nav">
    <a href="{{ route('member.dashboard') }}" class="nav-brand">
        <div class="nav-logo"><i class="fas fa-book-open"></i></div>
        <div class="nav-title">BukuHub</div>
        <span class="nav-pill">Anggota</span>
    </a>

    <div class="nav-links" id="navMenu">
        <a href="{{ route('member.dashboard') }}"   class="nl {{ request()->routeIs('member.dashboard')  ? 'on' : '' }}"><i class="fas fa-home"></i> Beranda</a>
        <a href="{{ route('member.books.index') }}"  class="nl {{ request()->routeIs('member.books.*')    ? 'on' : '' }}"><i class="fas fa-book"></i> Katalog</a>
        <a href="{{ route('member.loans.index') }}"  class="nl {{ request()->routeIs('member.loans.*')    ? 'on' : '' }}">
            <i class="fas fa-list-alt"></i> Pinjaman Saya
            @php $pc = Auth::user()->member->pendingLoans()->count() @endphp
            @if($pc > 0)<span class="nb">{{ $pc }}</span>@endif
        </a>
        <a href="{{ route('member.loans.create') }}" class="nl {{ request()->routeIs('member.loans.create') ? 'on' : '' }}"><i class="fas fa-plus-circle"></i> Ajukan Pinjam</a>
    </div>

    <div class="nav-right">
        @php $member = Auth::user()->member @endphp
        <div class="mpill">
            <div class="mava">{{ strtoupper(substr($member->name,0,1)) }}</div>
            <div>
                <div class="mname">{{ Str::words($member->name,2,'') }}</div>
                <div class="mcode">{{ $member->member_code }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
        <button class="mob-btn" onclick="document.getElementById('navMenu').classList.toggle('open')">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<main class="main">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-times-circle"></i> {{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}</div>
    @endif
    @yield('content')
</main>

@stack('scripts')
</body>
</html>
