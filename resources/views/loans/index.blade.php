@extends('layouts.app')

@section('title', 'Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('breadcrumb', 'Sirkulasi › Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Peminjaman</span>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Catat Peminjaman
        </a>
    </div>
    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="search-bar" style="margin-bottom:20px">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari kode, buku, anggota..."
                    value="{{ request('search') }}">
            </div>
            <select name="status" class="form-control" style="min-width:150px">
                <option value="">Semua Status</option>
                <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Menunggu</option>
                <option value="borrowed" {{ request('status') === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                <option value="overdue"  {{ request('status') === 'overdue'  ? 'selected' : '' }}>Terlambat</option>
                <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 28) }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ $loan->member->name }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted)">
                            <i class="fas fa-phone" style="width:12px"></i> {{ $loan->member->phone ?? '-' }}
                        </div>
                        @if($loan->member->address)
                        <div style="font-size:11.5px;color:var(--text-muted);max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $loan->member->address }}">
                            <i class="fas fa-map-marker-alt" style="width:12px"></i> {{ $loan->member->address }}
                        </div>
                        @endif
                    </td>
                    <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td style="font-size:13px">
                        {{ $loan->due_date->format('d M Y') }}
                        @if($loan->status !== 'returned' && $loan->due_date->isPast())
                            <div style="font-size:11px;color:var(--danger)">
                                {{ $loan->due_date->diffInDays(now()) }} hari terlambat
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($loan->status === 'returned')
                            <span class="badge badge-success">Dikembalikan</span>
                        @elseif($loan->status === 'overdue')
                            <span class="badge badge-danger">Terlambat</span>
                        @elseif($loan->status === 'pending')
                            <span class="badge badge-warning">Menunggu</span>
                        @elseif($loan->status === 'rejected')
                            <span class="badge badge-secondary">Ditolak</span>
                        @else
                            <span class="badge badge-info">Dipinjam</span>
                        @endif
                    </td>
                    <td style="font-size:13px">
                        @if($loan->fine > 0)
                            <span style="color:var(--danger);font-weight:500">Rp {{ number_format($loan->fine, 0, ',', '.') }}</span>
                        @else
                            <span style="color:var(--text-muted)">-</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($loan->status === 'pending')
                                <a href="{{ route('loans.approvals') }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-clipboard-check"></i> Proses
                                </a>
                            @elseif($loan->status !== 'returned' && $loan->status !== 'rejected')
                                <a href="{{ route('loans.return', $loan) }}" class="btn btn-success btn-sm" title="Kembalikan">
                                    <i class="fas fa-undo"></i> Kembalikan
                                </a>
                            @endif
                            @if($loan->status === 'returned' || $loan->status === 'rejected')
                                <form method="POST" action="{{ route('loans.destroy', $loan) }}"
                                    onsubmit="return confirm('Hapus data peminjaman ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-hand-holding-heart"></i>
                            <p>Belum ada data peminjaman</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($loans->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        {{ $loans->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
