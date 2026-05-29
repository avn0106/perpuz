@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . Auth::user()->name)

@section('content')

{{-- Stats Row --}}
<div class="stats-grid" style="grid-template-columns:repeat(7,1fr)">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalBooks) }}</div>
            <div class="stat-label">Total Buku</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalMembers) }}</div>
            <div class="stat-label">Anggota Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalLoans) }}</div>
            <div class="stat-label">Dipinjam</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ number_format($overdueLoans) }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f3e8ff;color:#7c3aed"><i class="fas fa-users-cog"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalUsers) }}</div>
            <div class="stat-label">Total User</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ecfdf5;color:#059669"><i class="fas fa-undo"></i></div>
        <div>
            <div class="stat-value">{{ number_format($returnedToday) }}</div>
            <div class="stat-label">Kembali Hari Ini</div>
        </div>
    </div>
    <div class="stat-card" style="{{ $pendingLoans > 0 ? 'border-color:#fde68a' : '' }}">
        <div class="stat-icon" style="background:#fffbeb;color:#d97706"><i class="fas fa-clipboard-check"></i></div>
        <div>
            <div class="stat-value">{{ number_format($pendingLoans) }}</div>
            <div class="stat-label">
                <a href="{{ route('loans.approvals') }}" style="color:var(--warning);text-decoration:none">Menunggu Persetujuan</a>
            </div>
        </div>
    </div>
</div>

{{-- Chart + Overdue --}}
<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:24px;margin-bottom:24px">

    {{-- Bar Chart --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Aktivitas 6 Bulan Terakhir</span>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:flex-end;gap:12px;height:160px;padding-bottom:8px">
                @foreach($monthlyStats as $stat)
                @php $maxVal = $monthlyStats->max(fn($s) => max($s['loans'], $s['returns'])) ?: 1; @endphp
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
                    <div style="width:100%;display:flex;gap:3px;align-items:flex-end;height:130px">
                        <div style="flex:1;background:var(--primary);border-radius:4px 4px 0 0;height:{{ max(4, ($stat['loans']/$maxVal)*100) }}%;opacity:.85;transition:.5s" title="Pinjam: {{ $stat['loans'] }}"></div>
                        <div style="flex:1;background:#22c55e;border-radius:4px 4px 0 0;height:{{ max(4, ($stat['returns']/$maxVal)*100) }}%;opacity:.85;transition:.5s" title="Kembali: {{ $stat['returns'] }}"></div>
                    </div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:500">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
            <div style="display:flex;gap:16px;justify-content:center;margin-top:8px">
                <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
                    <div style="width:12px;height:12px;background:var(--primary);border-radius:2px;opacity:.85"></div> Peminjaman
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
                    <div style="width:12px;height:12px;background:#22c55e;border-radius:2px;opacity:.85"></div> Pengembalian
                </div>
            </div>
        </div>
    </div>

    {{-- Overdue --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-exclamation-triangle" style="color:var(--danger)"></i> Keterlambatan</span>
            <a href="{{ route('loans.index', ['status'=>'overdue']) }}" class="btn btn-secondary btn-sm">Semua</a>
        </div>
        <div style="overflow-y:auto;max-height:240px">
            @forelse($overdueList as $loan)
            <div style="padding:12px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div style="font-size:13px;font-weight:500">{{ Str::limit($loan->book->title, 22) }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $loan->member->name }}</div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:12px;color:var(--danger);font-weight:600">
                        +{{ $loan->due_date->diffInDays(now()) }} hari
                    </div>
                    <div style="font-size:11px;color:var(--text-muted)">{{ $loan->due_date->format('d M') }}</div>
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

{{-- Peminjaman Terbaru + Buku Populer --}}
<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:24px;margin-bottom:24px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-clock" style="color:var(--primary)"></i> Peminjaman Terbaru</span>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Buku</th><th>Anggota</th><th>Jatuh Tempo</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recentLoans as $loan)
                    <tr>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 24) }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $loan->loan_date->format('d M Y') }}</div>
                        </td>
                        <td style="font-size:13px">{{ $loan->member->name }}</td>
                        <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            @if($loan->status==='returned') <span class="badge badge-success">Kembali</span>
                            @elseif($loan->status==='overdue') <span class="badge badge-danger">Terlambat</span>
                            @else <span class="badge badge-info">Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text-muted)">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-fire" style="color:#f97316"></i> Buku Populer</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>#</th><th>Judul</th><th>Pinjam</th></tr></thead>
                <tbody>
                    @forelse($popularBooks as $i => $book)
                    <tr>
                        <td>
                            <span style="width:24px;height:24px;background:{{ ['#fbbf24','#94a3b8','#cd7c2f'][$i] ?? '#e2e8f0' }};border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:{{ $i<3?'white':'var(--text-muted)' }}">{{ $i+1 }}</span>
                        </td>
                        <td>
                            <div style="font-size:13px;font-weight:500">{{ Str::limit($book->title, 26) }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $book->author }}</div>
                        </td>
                        <td><span class="badge badge-info">{{ $book->loans_count }}x</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;padding:30px;color:var(--text-muted)">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Quick Actions Admin --}}
<div class="card">
    <div class="card-header"><span class="card-title">Aksi Cepat</span></div>
    <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="{{ route('books.create') }}"   class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Buku</a>
        <a href="{{ route('members.create') }}" class="btn btn-success"><i class="fas fa-user-plus"></i> Tambah Anggota</a>
        <a href="{{ route('loans.create') }}"   class="btn btn-warning"><i class="fas fa-hand-holding-heart"></i> Catat Peminjaman</a>
        <a href="{{ route('users.create') }}"   class="btn btn-secondary" style="border-color:#7c3aed;color:#7c3aed"><i class="fas fa-user-shield"></i> Tambah User</a>
        <a href="{{ route('staff.index') }}"    class="btn btn-secondary" style="border-color:#0891b2;color:#0891b2"><i class="fas fa-user-tie"></i> Kelola Petugas</a>
        <a href="{{ route('loans.index', ['status'=>'overdue']) }}" class="btn btn-danger"><i class="fas fa-exclamation-triangle"></i> Lihat Keterlambatan</a>
    </div>
</div>

@endsection

@push('styles')
<style>
@media(max-width:1200px){
    .stats-grid{ grid-template-columns:repeat(4,1fr) !important }
}
@media(max-width:768px){
    .stats-grid{ grid-template-columns:repeat(2,1fr) !important }
}
</style>
@endpush
