<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - BukuHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;background:#f8fafc}
        .left{flex:1;position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px;color:white;background:linear-gradient(145deg,#1a0533 0%,#2d1b69 30%,#4c1d95 60%,#7c3aed 100%)}
        .left-grid{position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.06) 1px,transparent 1px);background-size:28px 28px;pointer-events:none}
        .glow{position:absolute;border-radius:50%;pointer-events:none;filter:blur(60px)}
        .glow-1{width:380px;height:380px;background:rgba(139,92,246,.4);top:-100px;left:-100px;animation:gm 10s ease-in-out infinite}
        .glow-2{width:300px;height:300px;background:rgba(236,72,153,.25);bottom:-80px;right:-80px;animation:gm 13s ease-in-out infinite reverse}
        .glow-3{width:180px;height:180px;background:rgba(56,189,248,.2);top:50%;left:50%;animation:gm 8s ease-in-out infinite 2s}
        @keyframes gm{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(20px,-20px) scale(1.1)}}
        .ring{position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,.08);pointer-events:none;animation:ra ease-in-out infinite}
        .ring-1{width:280px;height:280px;top:5%;left:-5%;animation-duration:12s}
        .ring-2{width:180px;height:180px;bottom:10%;right:5%;animation-duration:9s;animation-delay:-3s}
        @keyframes ra{0%,100%{transform:scale(1) rotate(0deg);opacity:.5}50%{transform:scale(1.07) rotate(5deg);opacity:.9}}
        .left-content{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;text-align:center;width:100%}
        .illustration{margin-bottom:22px;animation:fi 4s ease-in-out infinite;filter:drop-shadow(0 10px 28px rgba(0,0,0,.35))}
        @keyframes fi{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
        .left h1{font-size:28px;font-weight:800;margin-bottom:8px;text-shadow:0 2px 12px rgba(0,0,0,.25)}
        .left p{font-size:14px;opacity:.75;max-width:260px;line-height:1.7;margin-bottom:28px}
        .steps{display:flex;flex-direction:column;gap:10px;width:100%;max-width:260px}
        .step{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:11px 14px;font-size:13px;font-weight:500;transition:.25s}
        .step:hover{background:rgba(255,255,255,.18);transform:translateX(4px)}
        .step-num{width:28px;height:28px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0}
        .right{width:520px;display:flex;align-items:center;justify-content:center;padding:40px;overflow-y:auto}
        .form-box{width:100%;max-width:420px}
        .form-box h2{font-size:22px;font-weight:700;color:#0f172a;margin-bottom:4px}
        .form-box p{font-size:14px;color:#64748b;margin-bottom:28px}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-group{margin-bottom:14px}
        .form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px}
        .iw{position:relative}
        .iw i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:13px}
        .fc{width:100%;padding:10px 12px 10px 36px;border:1.5px solid #e5e7eb;border-radius:9px;font-size:14px;font-family:inherit;color:#0f172a;transition:.2s;background:white}
        .fc:focus{outline:none;border-color:#7c3aed;box-shadow:0 0 0 3px rgba(124,58,237,.1)}
        textarea.fc{padding-left:12px;min-height:65px;resize:vertical}
        .is-invalid{border-color:#ef4444!important}
        .invalid-feedback{color:#ef4444;font-size:11px;margin-top:3px}
        .btn{width:100%;padding:12px;background:#7c3aed;color:white;border:none;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer;transition:.2s;font-family:inherit;margin-top:4px}
        .btn:hover{background:#6d28d9}
        .links{text-align:center;margin-top:16px;font-size:13px;color:#64748b}
        .links a{color:#7c3aed;font-weight:500;text-decoration:none}
        .links a:hover{text-decoration:underline}
        @media(max-width:768px){.left{display:none}.right{width:100%;padding:28px 20px}}
        @media(max-width:480px){.form-row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="left">
    <div class="left-grid"></div>
    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>
    <div class="glow glow-3"></div>
    <div class="ring ring-1"></div>
    <div class="ring ring-2"></div>

    <div class="left-content">
        <div class="illustration">
            <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="60" cy="60" r="55" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.12)" stroke-width="1"/>
                <!-- Person reading -->
                <circle cx="60" cy="38" r="14" fill="rgba(255,255,255,0.9)"/>
                <path d="M35 90 C35 72 85 72 85 90" fill="rgba(255,255,255,0.85)"/>
                <!-- Book in hands -->
                <rect x="42" y="68" width="16" height="12" rx="2" fill="rgba(167,139,250,0.9)"/>
                <rect x="62" y="68" width="16" height="12" rx="2" fill="rgba(196,181,253,0.8)"/>
                <rect x="58" y="67" width="4" height="14" rx="1" fill="rgba(109,40,217,0.6)"/>
                <!-- Stars -->
                <circle cx="22" cy="28" r="2" fill="rgba(255,255,255,0.7)"/>
                <circle cx="98" cy="25" r="1.5" fill="rgba(255,255,255,0.6)"/>
                <circle cx="100" cy="92" r="2.5" fill="rgba(255,255,255,0.5)"/>
                <circle cx="20" cy="95" r="1.5" fill="rgba(255,255,255,0.6)"/>
            </svg>
        </div>
        <h1>Daftar Anggota</h1>
        <p>Bergabung dan nikmati kemudahan meminjam buku perpustakaan</p>
        <div class="steps">
            <div class="step"><div class="step-num">1</div> Isi data diri Anda</div>
            <div class="step"><div class="step-num">2</div> Akun langsung aktif</div>
            <div class="step"><div class="step-num">3</div> Mulai pinjam buku</div>
        </div>
    </div>
</div>
<div class="right">
    <div class="form-box">
        <h2>Buat Akun Anggota</h2>
        <p>Isi form di bawah untuk mendaftar</p>
        <form method="POST" action="{{ route('member.register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap *</label>
                <div class="iw"><i class="fas fa-user"></i>
                    <input type="text" name="name" class="fc @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                </div>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <div class="iw"><i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="fc @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="email@contoh.com" required>
                </div>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <div class="iw"><i class="fas fa-phone"></i>
                    <input type="text" name="phone" class="fc @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                </div>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="fc @error('address') is-invalid @enderror"
                    placeholder="Alamat lengkap (opsional)">{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <div class="iw"><i class="fas fa-lock"></i>
                        <input type="password" name="password" class="fc @error('password') is-invalid @enderror"
                            placeholder="Min. 8 karakter" required>
                    </div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi *</label>
                    <div class="iw"><i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" class="fc"
                            placeholder="Ulangi password" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Daftar Sekarang</button>
        </form>
        <div class="links">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
    </div>
</div>
</body>
</html>
