@extends('layouts.app')

@section('title', $member->name)
@section('page-title', 'Detail Anggota')
@section('breadcrumb', 'Sirkulasi › Anggota › Detail')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1.8fr;gap:24px;align-items:start">
    <!-- Info Anggota -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Profil Anggota</span>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endif
        </div>
        <div class="card-body">
            <div style="text-align:center;margin-bottom:24px">
                <div style="width:72px;height:72px;background:var(--primary);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:white">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
                <h2 style="font-size:18px;font-weight:700;margin-top:12px">{{ $member->name }}</h2>
                <span style="font-family:monospace;font-size:12px;background:#f1f5f9;padding:4px 10px;border-radius:6px;color:var(--text-muted)">
                    {{ $member->member_code }}
                </span>
            </div>

            <div style="display:flex;flex-direction:column;gap:0">
                <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-envelope" style="width:16px"></i> Email</span>
                    <span style="font-size:13px;font-weight:500">{{ $member->email }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-phone" style="width:16px"></i> Telepon</span>
                    <span style="font-size:13px;font-weight:500">{{ $member->phone ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-calendar" style="width:16px"></i> Bergabung</span>
                    <span style="font-size:13px;font-weight:500">{{ $member->joined_at->format('d M Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-circle" style="width:16px"></i> Status</span>
                    @if($member->status === 'active')
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Tidak Aktif</span>
                    @endif
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 0">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-book" style="width:16px"></i> Pinjaman Aktif</span>
                    <span style="font-size:13px;font-weight:500">{{ $member->activeLoans()->count() }} buku</span>
                </div>
            </div>

            @if($member->address)
            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
                <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px">Alamat</div>
                <p style="font-size:14px;line-height:1.6">{{ $member->address }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Riwayat Peminjaman</span>
            <span class="badge badge-info">{{ $member->loans->count() }} total</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($member->loans->sortByDesc('loan_date') as $loan)
                    <tr>
                        <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                        <td style="font-size:13px;font-weight:500">{{ Str::limit($loan->book->title, 25) }}</td>
                        <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            @if($loan->status === 'returned')
                                <span class="badge badge-success">Kembali</span>
                            @elseif($loan->status === 'overdue')
                                <span class="badge badge-danger">Terlambat</span>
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state" style="padding:30px">
                                <i class="fas fa-history" style="font-size:32px"></i>
                                <p>Belum pernah meminjam</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:16px">
    <a href="{{ route('members.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Anggota
    </a>
</div>
@endsection
