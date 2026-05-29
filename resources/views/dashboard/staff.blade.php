@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . Auth::user()->name)

@section('content')

{{-- Greeting Banner --}}
<div style="background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:16px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;color:white">
    <div>
        <div style="font-size:13px;opacity:.8;margin-bottom:4px">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</div>
        <div style="font-size:22px;font-weight:700">Halo, {{ Auth::user()->name }} 👋</div>
        <div style="font-size:14px;opacity:.8;margin-top:4px">Anda login sebagai <strong>Staff Perpustakaan</strong></div>
    </div>
    <div style="font-size:64px;opacity:.15"><i class="fas fa-book-open"></i></div>
</div>

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalBooks) }}</div>
            <div class="stat-label">Total Buku</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ number_format($availableBooks) }}</div>
            <div class="stat-label">Buku Tersedia</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalLoans) }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ number_format($overdueLoans) }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>
</div>

{{-- Aksi Cepat Staff --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><span class="card-title">Aksi Cepat</span></div>
    <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="{{ route('loans.create') }}" class="btn btn-primary" style="padding:12px 20px">
            <i class="fas fa-plus-circle"></i> Catat Peminjaman
        </a>
        <a href="{{ route('loans.index', ['status'=>'borrowed']) }}" class="btn btn-warning" style="padding:12px 20px">
            <i class="fas fa-undo"></i> Proses Pengembalian
        </a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary" style="padding:12px 20px">
            <i class="fas fa-search"></i> Cari Buku
        </a>
        <a href="{{ route('members.index') }}" class="btn btn-secondary" style="padding:12px 20px">
            <i class="fas fa-users"></i> Cari Anggota
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

    {{-- Peminjaman Hari Ini --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fas fa-calendar-day" style="color:var(--primary)"></i>
                Peminjaman Hari Ini
            </span>
            <span class="badge badge-info">{{ $myTodayLoans->count() }}</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Buku</th><th>Anggota</th><th>Jatuh Tempo</th></tr>
                </thead>
                <tbody>
                    @forelse($myTodayLoans as $loan)
                    <tr>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 24) }}</div>
                        </td>
                        <td style="font-size:13px">{{ $loan->member->name }}</td>
                        <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div style="text-align:center;padding:30px;color:var(--text-muted)">
                                <i class="fas fa-inbox" style="font-size:28px;opacity:.3;margin-bottom:8px"></i>
                                <p style="font-size:13px">Belum ada peminjaman hari ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Terlambat --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fas fa-exclamation-triangle" style="color:var(--danger)"></i>
                Perlu Ditagih
            </span>
            <a href="{{ route('loans.index', ['status'=>'overdue']) }}" class="btn btn-secondary btn-sm">Semua</a>
        </div>
        <div style="overflow-y:auto;max-height:280px">
            @forelse($overdueList as $loan)
            <div style="padding:12px 20px;border-bottom:1px solid var(--border)">
                <div style="display:flex;justify-content:space-between;align-items:flex-start">
                    <div style="flex:1;min-width:0">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ $loan->book->title }}
                        </div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">
                            {{ $loan->member->name }} · {{ $loan->member->phone ?? '-' }}
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;margin-left:12px">
                        <div style="font-size:12px;color:var(--danger);font-weight:700">
                            +{{ $loan->due_date->diffInDays(now()) }} hari
                        </div>
                        <a href="{{ route('loans.return', $loan) }}" class="btn btn-success btn-sm" style="margin-top:4px;font-size:11px;padding:3px 8px">
                            <i class="fas fa-undo"></i> Kembalikan
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div style="padding:40px;text-align:center;color:var(--text-muted)">
                <i class="fas fa-check-circle" style="font-size:28px;color:var(--success);margin-bottom:8px"></i>
                <p style="font-size:13px">Tidak ada keterlambatan</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- Riwayat Peminjaman Terbaru --}}
<div class="card" style="margin-top:24px">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-history" style="color:var(--primary)"></i> Riwayat Peminjaman Terbaru</span>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>Kode</th><th>Buku</th><th>Anggota</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($recentLoans as $loan)
                <tr>
                    <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 26) }}</div>
                    </td>
                    <td style="font-size:13px">{{ $loan->member->name }}</td>
                    <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                    <td>
                        @if($loan->status==='returned') <span class="badge badge-success">Kembali</span>
                        @elseif($loan->status==='overdue') <span class="badge badge-danger">Terlambat</span>
                        @else <span class="badge badge-info">Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        @if($loan->status !== 'returned')
                        <a href="{{ route('loans.return', $loan) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-undo"></i> Kembalikan
                        </a>
                        @else
                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="fas fa-eye"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted)">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
