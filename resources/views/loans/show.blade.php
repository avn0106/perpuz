@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('breadcrumb', 'Sirkulasi › Peminjaman › Detail')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <span class="card-title">Detail Peminjaman</span>
        <div style="display:flex;gap:8px">
            @if($loan->status === 'returned')
                <a href="{{ route('reports.loan-receipt',$loan) }}" target="_blank" class="btn btn-success btn-sm">
                    <i class="fas fa-print"></i> Cetak Bukti
                </a>
            @elseif(!in_array($loan->status,['pending','rejected','returned']))
                <a href="{{ route('loans.return', $loan) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-undo"></i> Kembalikan
                </a>
            @endif
            <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div style="display:flex;align-items:center;gap:16px;padding:16px;background:var(--bg);border-radius:10px;margin-bottom:24px">
            <div style="font-family:monospace;font-size:18px;font-weight:700;color:var(--primary)">{{ $loan->loan_code }}</div>
            <div>
                @if($loan->status === 'returned')
                    <span class="badge badge-success" style="font-size:13px;padding:5px 14px">Dikembalikan</span>
                @elseif($loan->status === 'overdue')
                    <span class="badge badge-danger" style="font-size:13px;padding:5px 14px">Terlambat</span>
                @else
                    <span class="badge badge-info" style="font-size:13px;padding:5px 14px">Sedang Dipinjam</span>
                @endif
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
            <div style="padding:16px;border:1px solid var(--border);border-radius:10px">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:8px">
                    <i class="fas fa-book"></i> Buku
                </div>
                <div style="font-weight:600;font-size:15px">{{ $loan->book->title }}</div>
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px">{{ $loan->book->author }}</div>
                <div style="margin-top:8px"><span class="badge badge-info">{{ $loan->book->category }}</span></div>
            </div>
            <div style="padding:16px;border:1px solid var(--border);border-radius:10px">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:8px">
                    <i class="fas fa-user"></i> Anggota
                </div>
                <div style="font-weight:600;font-size:15px">{{ $loan->member->name }}</div>
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px">{{ $loan->member->email }}</div>
                <div style="font-family:monospace;font-size:12px;margin-top:6px;color:var(--text-muted)">{{ $loan->member->member_code }}</div>
                @if($loan->member->phone)
                <div style="font-size:13px;color:var(--text-muted);margin-top:6px">
                    <i class="fas fa-phone" style="width:14px"></i> {{ $loan->member->phone }}
                </div>
                @endif
                @if($loan->member->address)
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px;line-height:1.5">
                    <i class="fas fa-map-marker-alt" style="width:14px"></i> {{ $loan->member->address }}
                </div>
                @endif
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:0">
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                <span style="font-size:13px;color:var(--text-muted)">Tanggal Pinjam</span>
                <span style="font-size:13px;font-weight:500">{{ $loan->loan_date->format('d F Y') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                <span style="font-size:13px;color:var(--text-muted)">Jatuh Tempo</span>
                <span style="font-size:13px;font-weight:500;{{ $loan->status !== 'returned' && $loan->due_date->isPast() ? 'color:var(--danger)' : '' }}">
                    {{ $loan->due_date->format('d F Y') }}
                </span>
            </div>
            @if($loan->return_date)
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                <span style="font-size:13px;color:var(--text-muted)">Tanggal Kembali</span>
                <span style="font-size:13px;font-weight:500">{{ $loan->return_date->format('d F Y') }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                <span style="font-size:13px;color:var(--text-muted)">Durasi Pinjam</span>
                <span style="font-size:13px;font-weight:500">{{ $loan->loan_date->diffInDays($loan->due_date) }} hari</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0">
                <span style="font-size:13px;color:var(--text-muted)">Denda</span>
                <span style="font-size:14px;font-weight:600;color:{{ $loan->fine > 0 ? 'var(--danger)' : 'var(--success)' }}">
                    {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : 'Tidak ada denda' }}
                </span>
            </div>
        </div>

        @if($loan->notes)
        <div style="margin-top:16px;padding:12px 16px;background:var(--bg);border-radius:8px">
            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px">Catatan</div>
            <p style="font-size:14px">{{ $loan->notes }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
