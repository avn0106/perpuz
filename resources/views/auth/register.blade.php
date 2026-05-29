<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Staff - BukuHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;background:#f8fafc}
        .left{flex:1;background:linear-gradient(160deg,#1e40af,#3b82f6);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px;color:white}
        .left-icon{font-size:56px;margin-bottom:20px;opacity:.9}
        .left h1{font-size:26px;font-weight:700;margin-bottom:8px}
        .left p{font-size:14px;opacity:.75;max-width:280px;text-align:center;line-height:1.6}
        .right{width:480px;display:flex;align-items:center;justify-content:center;padding:48px}
        .form-box{width:100%;max-width:360px}
        .form-box h2{font-size:22px;font-weight:700;color:#0f172a;margin-bottom:4px}
        .form-box p{font-size:14px;color:#64748b;margin-bottom:28px}
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px}
        .iw{position:relative}
        .iw i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:13px}
        .fc{width:100%;padding:11px 12px 11px 36px;border:1.5px solid #e5e7eb;border-radius:9px;font-size:14px;font-family:inherit;color:#0f172a;transition:.2s;background:white}
        .fc:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
        .is-invalid{border-color:#ef4444!important}
        .invalid-feedback{color:#ef4444;font-size:12px;margin-top:3px}
        .btn{width:100%;padding:12px;background:#2563eb;color:white;border:none;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer;transition:.2s;font-family:inherit;margin-top:4px}
        .btn:hover{background:#1d4ed8}
        .links{text-align:center;margin-top:16px;font-size:13px;color:#64748b}
        .links a{color:#2563eb;font-weight:500;text-decoration:none}
        .links a:hover{text-decoration:underline}
        @media(max-width:768px){.left{display:none}.right{width:100%;padding:32px 24px}}
    </style>
</head>
<body>
<div class="left">
    <div class="left-icon"><i class="fas fa-user-shield"></i></div>
    <h1>Daftar Staff</h1>
    <p>Buat akun untuk mengelola Platform Perpustakaan Digital</p>
</div>
<div class="right">
    <div class="form-box">
        <h2>Buat Akun Staff</h2>
        <p>Isi form di bawah untuk mendaftar</p>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap *</label>
                <div class="iw"><i class="fas fa-user"></i>
                    <input type="text" name="name" class="fc @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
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
                <label class="form-label">Password *</label>
                <div class="iw"><i class="fas fa-lock"></i>
                    <input type="password" name="password" class="fc @error('password') is-invalid @enderror"
                        placeholder="Min. 8 karakter" required>
                </div>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <div class="iw"><i class="fas fa-lock"></i>
                    <input type="password" name="password_confirmation" class="fc"
                        placeholder="Ulangi password" required>
                </div>
            </div>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Daftar</button>
        </form>
        <div class="links">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
    </div>
</div>
</body>
</html>
