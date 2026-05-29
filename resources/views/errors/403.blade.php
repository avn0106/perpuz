<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing:border-box; margin:0; padding:0 }
        body {
            font-family:'Inter',sans-serif;
            background:#f8fafc;
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
        }
        .box {
            text-align:center; padding:60px 40px;
            background:white; border-radius:20px;
            box-shadow:0 4px 24px rgba(0,0,0,.08);
            max-width:440px; width:100%;
        }
        .icon {
            width:80px; height:80px; border-radius:50%;
            background:#fef2f2; display:inline-flex;
            align-items:center; justify-content:center;
            font-size:36px; color:#dc2626; margin-bottom:24px;
        }
        h1 { font-size:28px; font-weight:700; color:#1e293b; margin-bottom:8px }
        p  { font-size:15px; color:#64748b; line-height:1.6; margin-bottom:28px }
        .btn {
            display:inline-flex; align-items:center; gap:8px;
            padding:11px 24px; border-radius:10px;
            font-size:14px; font-weight:600; text-decoration:none;
            background:#2563eb; color:white; transition:.2s;
        }
        .btn:hover { background:#1d4ed8 }
        .code { font-size:72px; font-weight:800; color:#e2e8f0; line-height:1; margin-bottom:16px }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">403</div>
        <div class="icon"><i class="fas fa-lock"></i></div>
        <h1>Akses Ditolak</h1>
        <p>Anda tidak memiliki izin untuk mengakses halaman ini. Fitur ini hanya tersedia untuk <strong>Administrator</strong>.</p>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="btn">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</body>
</html>
