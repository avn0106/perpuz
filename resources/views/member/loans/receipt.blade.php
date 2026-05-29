<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian — {{ $loan->loan_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Inter',sans-serif;background:#f4f2ff;min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:28px 16px}

    /* Toolbar */
    .toolbar{display:flex;gap:10px;margin-bottom:20px;width:100%;max-width:700px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:8px;font-size:14px;font-weight:600;border:none;cursor:pointer;font-family:inherit;text-decoration:none;transition:.2s}
    .btn-pdf{background:#dc2626;color:white}.btn-pdf:hover{background:#b91c1c}
    .btn-print{background:#059669;color:white}.btn-print:hover{background:#047857}
    .btn-back{background:white;color:#374151;border:1px solid #e5e7eb}.btn-back:hover{background:#f9fafb}

    /* Paper */
    .paper{background:white;width:100%;max-width:700px;border-radius:16px;box-shadow:0 8px 32px rgba(124,58,237,.12);overflow:hidden}

    /* Header */
    .hdr{background:linear-gradient(135deg,#4c1d95,#7c3aed,#a78bfa);color:white;padding:28px 36px;display:flex;align-items:center;justify-content:space-between;position:relative;overflow:hidden}
    .hdr::before{content:'';position:absolute;right:-30px;top:-30px;width:160px;height:160px;background:rgba(255,255,255,.06);border-radius:50%}
    .hdr::after{content:'';position:absolute;right:60px;bottom:-40px;width:100px;height:100px;background:rgba(255,255,255,.04);border-radius:50%}
    .hdr-left{display:flex;align-items:center;gap:14px;position:relative;z-index:1}
    .hdr-icon{width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px}
    .hdr-title{font-size:22px;font-weight:800;letter-spacing:-.3px}
    .hdr-sub{font-size:12px;opacity:.75;margin-top:2px}
    .hdr-right{text-align:right;position:relative;z-index:1}
    .hdr-code{font-size:20px;font-weight:800;font-family:monospace;background:rgba(255,255,255,.15);padding:6px 14px;border-radius:8px}
    .hdr-date{font-size:11px;opacity:.7;margin-top:6px}

    /* Status bar */
    .sbar{background:#ecfdf5;border-bottom:2px solid #a7f3d0;padding:12px 36px;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:700;color:#059669}

    /* Body */
    .body{padding:32px 36px}
    .sec{margin-bottom:24px}
    .sec-title{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#a78bfa;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #f5f3ff;display:flex;align-items:center;gap:6px}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .item label{display:block;font-size:11px;color:#94a3b8;font-weight:600;margin-bottom:3px;text-transform:uppercase;letter-spacing:.04em}
    .item p{font-size:14px;font-weight:600;color:#1e293b;line-height:1.4}
    .item p.mono{font-family:monospace;font-size:15px;color:#7c3aed}
    .item p.big{font-size:17px}

    /* Fine box */
    .fine-box{border-radius:12px;padding:18px 22px;display:flex;align-items:center;justify-content:space-between}
    .fine-ok{background:#ecfdf5;border:2px solid #a7f3d0}
    .fine-bad{background:#fef2f2;border:2px solid #fecaca}
    .fine-label{font-size:14px;font-weight:700}
    .fine-sub{font-size:12px;opacity:.7;margin-top:3px}
    .fine-amount{font-size:26px;font-weight:800}
    .fine-ok .fine-label,.fine-ok .fine-amount{color:#059669}
    .fine-bad .fine-label,.fine-bad .fine-amount{color:#dc2626}

    /* TTD */
    .ttd{display:grid;grid-template-columns:repeat(3,1fr);gap:32px;margin-top:28px;padding-top:24px;border-top:2px dashed #e5e7eb}
    .ttd-col{text-align:center}
    .ttd-role{font-size:12px;font-weight:600;color:#64748b;margin-bottom:56px}
    .ttd-line{border-top:1.5px solid #374151;padding-top:6px}
    .ttd-name{font-size:12px;font-weight:700;color:#1e293b}
    .ttd-note{font-size:11px;color:#94a3b8;margin-top:2px}

    /* Footer */
    .ftr{background:#f8f7ff;border-top:1px solid #e5e7eb;padding:16px 36px;display:flex;align-items:center;justify-content:space-between}
    .ftr-note{font-size:11.5px;color:#94a3b8;line-height:1.6}
    .ftr-note strong{color:#7c3aed}
    .ftr-logo{font-size:13px;font-weight:800;color:#7c3aed;opacity:.5}

    /* Print */
    @media print{
        body{background:white;padding:0}
        .toolbar{display:none!important}
        .paper{box-shadow:none;border-radius:0;max-width:100%}
        @page{margin:0;size:A5}
    }
    </style>
</head>
<body>

<div class="toolbar">
    <button onclick="window.print()" class="btn btn-print">
        <i class="fas fa-print"></i> Cetak
    </button>
    <button onclick="printPDF()" class="btn btn-pdf">
        <i class="fas fa-file-pdf"></i> Simpan PDF
    </button>
    <a href="{{ route('member.loans.index') }}" class="btn btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="paper" id="receipt">

    <div class="hdr">
        <div class="hdr-left">
            <div class="hdr-icon"><i class="fas fa-book-open"></i></div>
            <div>
                <div class="hdr-title">BukuHub</div>
                <div class="hdr-sub">Struk Pengembalian Buku</div>
            </div>
        </div>
        <div class="hdr-right">
            <div class="hdr-code">{{ $loan->loan_code }}</div>
            <div class="hdr-date">Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}</div>
        </div>
    </div>

    <div class="sbar">
        <i class="fas fa-check-circle" style="font-size:18px"></i>
        Buku berhasil dikembalikan pada {{ $loan->return_date->isoFormat('D MMMM Y') }}
    </div>

    <div class="body">

        {{-- Buku --}}
        <div class="sec">
            <div class="sec-title"><i class="fas fa-book"></i> Informasi Buku</div>
            <div class="grid2">
                <div class="item" style="grid-column:span 2">
                    <label>Judul Buku</label>
                    <p class="big">{{ $loan->book->title }}</p>
                </div>
                <div class="item"><label>Pengarang</label><p>{{ $loan->book->author }}</p></div>
                <div class="item"><label>Kategori</label><p>{{ $loan->book->category }}</p></div>
                @if($loan->book->isbn)
                <div class="item"><label>ISBN</label><p class="mono">{{ $loan->book->isbn }}</p></div>
                @endif
                @if($loan->book->publisher)
                <div class="item"><label>Penerbit</label><p>{{ $loan->book->publisher }}</p></div>
                @endif
            </div>
        </div>

        {{-- Anggota --}}
        <div class="sec">
            <div class="sec-title"><i class="fas fa-user"></i> Informasi Anggota</div>
            <div class="grid2">
                <div class="item"><label>Nama</label><p>{{ $loan->member->name }}</p></div>
                <div class="item"><label>Kode Anggota</label><p class="mono">{{ $loan->member->member_code }}</p></div>
                <div class="item"><label>Email</label><p>{{ $loan->member->email }}</p></div>
                @if($loan->member->phone)
                <div class="item"><label>Telepon</label><p>{{ $loan->member->phone }}</p></div>
                @endif
                @if($loan->member->address)
                <div class="item" style="grid-column:span 2"><label>Alamat</label><p>{{ $loan->member->address }}</p></div>
                @endif
            </div>
        </div>

        {{-- Detail --}}
        <div class="sec">
            <div class="sec-title"><i class="fas fa-calendar-alt"></i> Detail Peminjaman</div>
            <div class="grid2">
                <div class="item"><label>Tanggal Pinjam</label><p>{{ $loan->loan_date->isoFormat('D MMMM Y') }}</p></div>
                <div class="item"><label>Jatuh Tempo</label>
                    <p style="color:{{ $loan->return_date->gt($loan->due_date)?'#dc2626':'#059669' }}">
                        {{ $loan->due_date->isoFormat('D MMMM Y') }}
                    </p>
                </div>
                <div class="item"><label>Tanggal Kembali</label><p>{{ $loan->return_date->isoFormat('D MMMM Y') }}</p></div>
                <div class="item"><label>Durasi Pinjam</label><p>{{ $loan->loan_date->diffInDays($loan->return_date) }} hari</p></div>
            </div>
        </div>

        {{-- Denda --}}
        <div class="sec" style="margin-bottom:0">
            <div class="sec-title"><i class="fas fa-receipt"></i> Informasi Denda</div>
            <div class="fine-box {{ $loan->fine > 0 ? 'fine-bad' : 'fine-ok' }}">
                <div>
                    <div class="fine-label">
                        @if($loan->fine > 0)
                            <i class="fas fa-exclamation-triangle"></i>
                            Terlambat {{ $loan->due_date->diffInDays($loan->return_date) }} hari
                        @else
                            <i class="fas fa-check-circle"></i> Dikembalikan tepat waktu
                        @endif
                    </div>
                    <div class="fine-sub">
                        {{ $loan->fine > 0 ? 'Rp 1.000 × '.$loan->due_date->diffInDays($loan->return_date).' hari' : 'Tidak ada denda' }}
                    </div>
                </div>
                <div class="fine-amount">
                    {{ $loan->fine > 0 ? 'Rp '.number_format($loan->fine,0,',','.') : 'Rp 0' }}
                </div>
            </div>
        </div>

        {{-- Tanda Tangan --}}
        <div class="ttd">
            <div class="ttd-col">
                <div class="ttd-role">Mengetahui,</div>
                <div class="ttd-line">
                    <div class="ttd-name">Kepala Perpustakaan</div>
                    <div class="ttd-note">( ........................... )</div>
                </div>
            </div>
            <div class="ttd-col">
                <div class="ttd-role">Petugas,</div>
                <div class="ttd-line">
                    <div class="ttd-name">Petugas Perpustakaan</div>
                    <div class="ttd-note">( ........................... )</div>
                </div>
            </div>
            <div class="ttd-col">
                <div class="ttd-role">Peminjam,</div>
                <div class="ttd-line">
                    <div class="ttd-name">{{ $loan->member->name }}</div>
                    <div class="ttd-note">( ........................... )</div>
                </div>
            </div>
        </div>

    </div>

    <div class="ftr">
        <div class="ftr-note">
            <strong>BukuHub</strong> — Platform Perpustakaan Digital<br>
            Dokumen ini dicetak otomatis. Simpan sebagai bukti pengembalian.
        </div>
        <div class="ftr-logo"><i class="fas fa-book-open"></i> BukuHub</div>
    </div>

</div>

<script>
function printPDF() {
    // Trigger browser save-as-PDF via print dialog
    const style = document.createElement('style');
    style.textContent = `
        @media print {
            @page { size: A5; margin: 0; }
        }
    `;
    document.head.appendChild(style);
    window.print();
    document.head.removeChild(style);
}
</script>
</body>
</html>
