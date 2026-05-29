<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BukuHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;background:#f8fafc}

        /* ── LEFT PANEL ─────────────────────────────────────── */
        .left{
            flex:1;
            position:relative;
            overflow:hidden;
            display:flex;flex-direction:column;
            align-items:center;justify-content:center;
            padding:56px 48px;
            color:white;
            background: linear-gradient(145deg, #0a1628 0%, #0f2460 25%, #1a3a8f 55%, #2563eb 80%, #3b82f6 100%);
        }

        /* Grid dot pattern */
        .left-grid{
            position:absolute;inset:0;
            background-image:radial-gradient(rgba(255,255,255,.06) 1px, transparent 1px);
            background-size:30px 30px;
            pointer-events:none;
        }

        /* Glow orbs */
        .glow{position:absolute;border-radius:50%;pointer-events:none;filter:blur(60px)}
        .glow-1{width:420px;height:420px;background:rgba(59,130,246,.35);top:-120px;left:-120px;animation:glowMove 10s ease-in-out infinite}
        .glow-2{width:320px;height:320px;background:rgba(139,92,246,.28);bottom:-80px;right:-80px;animation:glowMove 13s ease-in-out infinite reverse}
        .glow-3{width:200px;height:200px;background:rgba(56,189,248,.22);top:55%;left:55%;animation:glowMove 8s ease-in-out infinite 3s}
        @keyframes glowMove{
            0%,100%{transform:translate(0,0) scale(1)}
            33%{transform:translate(20px,-20px) scale(1.08)}
            66%{transform:translate(-15px,15px) scale(.95)}
        }

        /* Floating rings */
        .ring{position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,.08);pointer-events:none;animation:ringAnim ease-in-out infinite}
        .ring-1{width:300px;height:300px;top:5%;left:-5%;animation-duration:14s}
        .ring-2{width:200px;height:200px;bottom:10%;right:5%;animation-duration:10s;animation-delay:-4s}
        .ring-3{width:140px;height:140px;top:55%;left:10%;animation-duration:8s;animation-delay:-6s}
        @keyframes ringAnim{
            0%,100%{transform:scale(1) rotate(0deg);opacity:.5}
            50%{transform:scale(1.06) rotate(6deg);opacity:.9}
        }

        /* Content */
        .left-content{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;text-align:center;width:100%}

        /* SVG Book illustration */
        .illustration{margin-bottom:28px;animation:floatIllus 4s ease-in-out infinite;filter:drop-shadow(0 12px 32px rgba(0,0,0,.35))}
        @keyframes floatIllus{
            0%,100%{transform:translateY(0)}
            50%{transform:translateY(-10px)}
        }

        .left h1{font-size:36px;font-weight:800;letter-spacing:-.5px;margin-bottom:8px;text-shadow:0 2px 16px rgba(0,0,0,.25)}
        .left .tagline{font-size:15px;opacity:.75;max-width:280px;line-height:1.7;margin-bottom:36px}

        /* Feature pills */
        .feats{display:flex;flex-direction:column;gap:10px;width:100%;max-width:290px}
        .feat{
            display:flex;align-items:center;gap:12px;
            background:rgba(255,255,255,.1);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.15);
            border-radius:12px;padding:11px 16px;
            font-size:13px;font-weight:500;
            transition:all .25s;cursor:default;
        }
        .feat:hover{background:rgba(255,255,255,.18);transform:translateX(5px);border-color:rgba(255,255,255,.3)}
        .feat-icon{
            width:32px;height:32px;border-radius:9px;
            background:rgba(255,255,255,.18);
            display:flex;align-items:center;justify-content:center;
            font-size:13px;flex-shrink:0;
        }

        /* ── RIGHT PANEL ─────────────────────────────────────── */
        .right{width:480px;display:flex;align-items:center;justify-content:center;padding:48px}
        .form-box{width:100%;max-width:380px}
        .form-box h2{font-size:26px;font-weight:800;color:#0f172a;margin-bottom:6px}
        .form-box .sub{font-size:14px;color:#64748b;margin-bottom:32px}
        .form-group{margin-bottom:18px}
        .form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
        .iw{position:relative}
        .iw i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:14px}
        .fc{width:100%;padding:11px 12px 11px 38px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:14px;font-family:inherit;color:#0f172a;transition:.2s;background:white}
        .fc:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1)}
        .is-invalid{border-color:#ef4444!important}
        .invalid-feedback{color:#ef4444;font-size:12px;margin-top:4px}
        .row{display:flex;align-items:center;margin-bottom:20px}
        .row label{display:flex;align-items:center;gap:6px;font-size:13px;color:#64748b;cursor:pointer}
        .btn{width:100%;padding:13px;background:linear-gradient(135deg,#2563eb,#3b82f6);color:white;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;transition:.2s;font-family:inherit;box-shadow:0 4px 16px rgba(37,99,235,.3)}
        .btn:hover{background:linear-gradient(135deg,#1d4ed8,#2563eb);box-shadow:0 6px 20px rgba(37,99,235,.4);transform:translateY(-1px)}
        .links{text-align:center;margin-top:20px;font-size:13px;color:#64748b}
        .links a{color:#2563eb;font-weight:600;text-decoration:none}
        .links a:hover{text-decoration:underline}
        @media(max-width:768px){.left{display:none}.right{width:100%;padding:32px 24px}}
    </style>
</head>
<body>

{{-- LEFT PANEL --}}
<div class="left">
    <div class="left-grid"></div>
    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>
    <div class="glow glow-3"></div>
    <div class="ring ring-1"></div>
    <div class="ring ring-2"></div>
    <div class="ring ring-3"></div>

    <div class="left-content">
        {{-- SVG Illustration --}}
        <div class="illustration">
            <svg width="140" height="140" viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Glow circle behind -->
                <circle cx="70" cy="70" r="65" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.12)" stroke-width="1"/>
                <!-- Open book -->
                <g filter="url(#shadow)">
                    <!-- Left page -->
                    <path d="M70 45 C70 45 45 42 28 50 L28 100 C45 92 70 95 70 95 Z" fill="white" opacity="0.95"/>
                    <!-- Right page -->
                    <path d="M70 45 C70 45 95 42 112 50 L112 100 C95 92 70 95 70 95 Z" fill="white" opacity="0.85"/>
                    <!-- Spine -->
                    <rect x="68" y="44" width="4" height="52" rx="2" fill="rgba(37,99,235,0.4)"/>
                    <!-- Lines on left page -->
                    <line x1="38" y1="62" x2="62" y2="60" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                    <line x1="38" y1="70" x2="62" y2="68" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" opacity="0.4"/>
                    <line x1="38" y1="78" x2="58" y2="76" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" opacity="0.3"/>
                    <!-- Lines on right page -->
                    <line x1="78" y1="60" x2="102" y2="62" stroke="#93c5fd" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                    <line x1="78" y1="68" x2="102" y2="70" stroke="#93c5fd" stroke-width="2" stroke-linecap="round" opacity="0.4"/>
                    <line x1="78" y1="76" x2="98" y2="78" stroke="#93c5fd" stroke-width="2" stroke-linecap="round" opacity="0.3"/>
                </g>
                <!-- Star sparkles -->
                <circle cx="25" cy="35" r="2.5" fill="rgba(255,255,255,0.7)" opacity="0.8"/>
                <circle cx="115" cy="30" r="2" fill="rgba(255,255,255,0.6)" opacity="0.7"/>
                <circle cx="118" cy="105" r="3" fill="rgba(255,255,255,0.5)" opacity="0.6"/>
                <circle cx="22" cy="108" r="2" fill="rgba(255,255,255,0.6)" opacity="0.7"/>
                <!-- Small books stacked -->
                <rect x="30" y="105" width="22" height="6" rx="2" fill="rgba(255,255,255,0.3)"/>
                <rect x="32" y="100" width="18" height="6" rx="2" fill="rgba(255,255,255,0.2)"/>
                <rect x="88" y="105" width="22" height="6" rx="2" fill="rgba(255,255,255,0.3)"/>
                <rect x="90" y="100" width="18" height="6" rx="2" fill="rgba(255,255,255,0.2)"/>
                <defs>
                    <filter id="shadow" x="-10%" y="-10%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="rgba(0,0,0,0.3)"/>
                    </filter>
                </defs>
            </svg>
        </div>

        <h1>BukuHub</h1>
        <p class="tagline">Platform perpustakaan digital yang mudah dan modern</p>

        <div class="feats">
            <div class="feat">
                <div class="feat-icon"><i class="fas fa-book"></i></div>
                Kelola koleksi buku
            </div>
            <div class="feat">
                <div class="feat-icon"><i class="fas fa-users"></i></div>
                Manajemen anggota
            </div>
            <div class="feat">
                <div class="feat-icon"><i class="fas fa-hand-holding-heart"></i></div>
                Peminjaman & pengembalian
            </div>
            <div class="feat">
                <div class="feat-icon"><i class="fas fa-star"></i></div>
                Ulasan buku
            </div>
        </div>
    </div>
</div>

{{-- RIGHT PANEL --}}
<div class="right">
    <div class="form-box">
        <h2>Selamat datang</h2>
        <p class="sub">Masuk ke akun Anda untuk melanjutkan</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="iw"><i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="fc @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
                </div>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="iw"><i class="fas fa-lock"></i>
                    <input type="password" name="password" class="fc @error('password') is-invalid @enderror"
                        placeholder="••••••••" required>
                </div>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <label><input type="checkbox" name="remember"> Ingat saya</label>
            </div>
            <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Masuk</button>
        </form>
        <div class="links">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar Staff</a> ·
            <a href="{{ route('member.register') }}">Daftar Anggota</a>
        </div>
    </div>
</div>

</body>
</html>
