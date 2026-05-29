@extends('layouts.app')
@section('title','Laporan Peminjaman')
@section('page-title','Laporan Peminjaman & Pengembalian')
@section('breadcrumb','Laporan › Peminjaman')

@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-list"></i></div>
        <div><div class="stat-value">{{ $summary['total'] }}</div><div class="stat-label">Total Transaksi</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-book"></i></div>
        <div><div class="stat-value">{{ $summary['borrowed'] }}</div><div class="stat-label">Dipinjam</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-undo"></i></div>
        <div><div class="stat-value">{{ $summary['returned'] }}</div><div class="stat-label">Dikembalikan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div><div class="stat-value">{{ $summary['overdue'] }}</div><div class="stat-label">Terlambat</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf4ff;color:#9333ea"><i class="fas fa-money-bill"></i></div>
        <div><div class="stat-value" style="font-size:18px">Rp {{ number_format($summary['fine'],0,',','.') }}</div><div class="stat-label">Total Denda</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-file-alt" style="color:var(--primary)"></i> Laporan Peminjaman & Pengembalian</span>
        <div style="display:flex;gap:8px">
            <button onclick="window.print()" class="btn btn-success btn-sm"><i class="fas fa-print"></i> Cetak</button>
            <button onclick="savePDF()" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</button>
        </div>
    </div>

    <div style="padding:14px 20px;border-bottom:1px solid var(--border)">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Dari</label>
                <input type="date" name="from" class="form-control" style="min-width:140px" value="{{ $from->format('Y-m-d') }}">
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Sampai</label>
                <input type="date" name="to" class="form-control" style="min-width:140px" value="{{ $to->format('Y-m-d') }}">
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Status</label>
                <select name="status" class="form-control" style="min-width:160px">
                    <option value="">Semua</option>
                    <option value="borrowed" {{ request('status')==='borrowed'?'selected':'' }}>Dipinjam</option>
                    <option value="returned" {{ request('status')==='returned'?'selected':'' }}>Dikembalikan</option>
                    <option value="overdue"  {{ request('status')==='overdue' ?'selected':'' }}>Terlambat</option>
                    <option value="pending"  {{ request('status')==='pending' ?'selected':'' }}>Menunggu</option>
                    <option value="return_requested" {{ request('status')==='return_requested'?'selected':'' }}>Pengajuan Kembali</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['from','to','status']))
            <a href="{{ route('reports.loans') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
        <div style="font-size:12px;color:var(--text-muted);margin-top:8px">
            Periode: <strong>{{ $from->isoFormat('D MMMM Y') }}</strong> — <strong>{{ $to->isoFormat('D MMMM Y') }}</strong>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Kode</th><th>Buku</th><th>Anggota</th><th>Alamat</th>
                    <th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th>
                    <th>Status</th><th>Denda</th><th>Struk</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                @php
                    $bm=['pending'=>['badge-warning','Menunggu'],'borrowed'=>['badge-info','Dipinjam'],
                         'return_requested'=>['badge-info','Pengajuan Kembali'],'returned'=>['badge-success','Dikembalikan'],
                         'overdue'=>['badge-danger','Terlambat'],'rejected'=>['badge-secondary','Ditolak']];
                    [$bc,$bl]=$bm[$loan->status]??['badge-secondary',$loan->status];
                @endphp
                <tr>
                    <td style="color:var(--text-muted);font-size:12px">{{ $loans->firstItem()+$loop->index }}</td>
                    <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ Str::limit($loan->book->title,24) }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ $loan->member->name }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">{{ $loan->member->member_code }}</div>
                        @if($loan->member->phone)<div style="font-size:11px;color:var(--text-muted)"><i class="fas fa-phone" style="width:10px"></i> {{ $loan->member->phone }}</div>@endif
                    </td>
                    <td style="font-size:12px;color:var(--text-muted);max-width:130px">{{ $loan->member->address ?? '-' }}</td>
                    <td style="font-size:12px">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td style="font-size:12px;color:{{ $loan->status!=='returned'&&$loan->due_date->isPast()?'var(--danger)':'inherit' }}">{{ $loan->due_date->format('d M Y') }}</td>
                    <td style="font-size:12px">{{ $loan->return_date?$loan->return_date->format('d M Y'):'-' }}</td>
                    <td><span class="badge {{ $bc }}" style="font-size:11px">{{ $bl }}</span></td>
                    <td style="font-size:12px;font-weight:600;color:{{ $loan->fine>0?'var(--danger)':'var(--text-muted)' }}">
                        {{ $loan->fine>0?'Rp '.number_format($loan->fine,0,',','.'): '-' }}
                    </td>
                    <td>
                        @if($loan->status==='returned')
                        <a href="{{ route('reports.loan-receipt',$loan) }}" target="_blank"
                            class="btn btn-sm" style="background:#f0fdf4;color:#059669;border:1px solid #a7f3d0">
                            <i class="fas fa-receipt"></i>
                        </a>
                        @else
                        <span style="color:var(--text-muted);font-size:12px">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="11"><div class="empty-state"><i class="fas fa-file-alt"></i><p>Tidak ada data</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($loans->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border)">{{ $loans->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

{{-- Tanda tangan — hanya saat cetak --}}
<div class="ttd-wrap">
    <div style="text-align:center;margin-bottom:10px">
        <div style="font-size:14px;font-weight:700">BukuHub — Platform Perpustakaan Digital</div>
        <div style="font-size:11px;color:#64748b;margin-top:3px">
            Laporan Peminjaman & Pengembalian &nbsp;|&nbsp;
            Periode: {{ $from->isoFormat('D MMMM Y') }} — {{ $to->isoFormat('D MMMM Y') }} &nbsp;|&nbsp;
            Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
        </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:40px;margin-top:28px">
        @foreach([['Mengetahui,','Kepala Perpustakaan','( ........................... )'],['Diperiksa,','Petugas Perpustakaan','( ........................... )'],['Dibuat oleh,',Auth::user()->name,Auth::user()->role_label]] as $col)
        <div style="text-align:center">
            <div style="font-size:12px;font-weight:600;color:#64748b;margin-bottom:60px">{{ $col[0] }}</div>
            <div style="border-top:1.5px solid #374151;padding-top:6px">
                <div style="font-size:12px;font-weight:700;color:#1e293b">{{ $col[1] }}</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px">{{ $col[2] }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('styles')
<style>
.ttd-wrap{display:none}
@media print{
    .sidebar,.topbar,form,.btn,.pagination{display:none!important}
    .main-wrapper{margin-left:0!important}
    .card{box-shadow:none!important}
    body{background:white!important}
    .ttd-wrap{display:block!important;margin-top:32px;padding:20px 0 0}
    @page{size:A4 landscape;margin:1cm}
}
</style>
@endpush

@push('scripts')
<script>
function savePDF(){
    document.title='Laporan-Peminjaman-{{ $from->format("Ymd") }}-{{ $to->format("Ymd") }}';
    window.print();
}
</script>
@endpush
