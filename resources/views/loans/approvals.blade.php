@extends('layouts.app')
@section('title', 'Persetujuan')
@section('page-title', 'Persetujuan Pinjaman & Pengembalian')
@section('breadcrumb', 'Sirkulasi › Persetujuan')

@section('content')

{{-- Tab --}}
<div style="display:flex;gap:0;margin-bottom:24px;border-bottom:2px solid var(--border)">
    <button onclick="showTab('pinjam')" id="tab-pinjam"
        style="padding:10px 24px;font-size:14px;font-weight:600;border:none;background:none;cursor:pointer;border-bottom:2px solid var(--primary);margin-bottom:-2px;color:var(--primary)">
        <i class="fas fa-hand-holding-heart"></i> Permintaan Pinjam
        @if($pending->total() > 0)
            <span style="background:var(--warning);color:white;font-size:11px;padding:1px 7px;border-radius:10px;margin-left:4px">{{ $pending->total() }}</span>
        @endif
    </button>
    <button onclick="showTab('kembali')" id="tab-kembali"
        style="padding:10px 24px;font-size:14px;font-weight:600;border:none;background:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;color:var(--text-muted)">
        <i class="fas fa-undo"></i> Pengajuan Pengembalian
        @if($returnRequests->total() > 0)
            <span style="background:var(--info);color:white;font-size:11px;padding:1px 7px;border-radius:10px;margin-left:4px">{{ $returnRequests->total() }}</span>
        @endif
    </button>
</div>

{{-- ── TAB 1: Permintaan Pinjam ── --}}
<div id="panel-pinjam">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-clipboard-list" style="color:var(--warning)"></i> Permintaan Peminjaman</span>
            <span class="badge badge-warning">{{ $pending->total() }} menunggu</span>
        </div>
        @if($pending->isEmpty())
            <div class="empty-state"><i class="fas fa-check-circle" style="color:var(--success)"></i><p>Tidak ada permintaan pinjam</p></div>
        @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Kode</th><th>Buku</th><th>Anggota</th><th>Diajukan</th><th>Jatuh Tempo</th><th>Stok</th><th>Catatan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($pending as $loan)
                    <tr>
                        <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 28) }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                        </td>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ $loan->member->name }}</div>
                            <div style="font-size:11.5px;color:var(--text-muted)">{{ $loan->member->member_code }}</div>
                            @if($loan->member->phone)
                            <div style="font-size:11.5px;color:var(--text-muted)">
                                <i class="fas fa-phone" style="width:11px"></i> {{ $loan->member->phone }}
                            </div>
                            @endif
                            @if($loan->member->address)
                            <div style="font-size:11.5px;color:var(--text-muted);max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $loan->member->address }}">
                                <i class="fas fa-map-marker-alt" style="width:11px"></i> {{ $loan->member->address }}
                            </div>
                            @endif
                        </td>
                        <td style="font-size:13px">{{ $loan->created_at->format('d M Y') }}</td>
                        <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            @if($loan->book->available_stock > 0)
                                <span class="badge badge-success">{{ $loan->book->available_stock }} tersedia</span>
                            @else
                                <span class="badge badge-danger">Habis</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--text-muted)">{{ $loan->notes ? Str::limit($loan->notes, 30) : '-' }}</td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap">
                                @if($loan->book->available_stock > 0)
                                <form method="POST" action="{{ route('loans.approve', $loan) }}" onsubmit="return confirm('Setujui peminjaman ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Setujui</button>
                                </form>
                                @endif
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="document.getElementById('reject-{{ $loan->id }}').classList.toggle('hidden')">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </div>
                            <form method="POST" action="{{ route('loans.reject', $loan) }}"
                                id="reject-{{ $loan->id }}" class="hidden"
                                style="margin-top:8px;padding:10px;background:var(--danger-light);border-radius:8px">
                                @csrf
                                <input type="text" name="reason" class="form-control" style="font-size:12px;margin-bottom:6px" placeholder="Alasan penolakan..." required>
                                <button type="submit" class="btn btn-danger btn-sm" style="width:100%">Konfirmasi Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($pending->hasPages())
        <div style="padding:16px 24px;border-top:1px solid var(--border)">{{ $pending->links('pagination::bootstrap-5') }}</div>
        @endif
        @endif
    </div>
</div>

{{-- ── TAB 2: Pengajuan Pengembalian ── --}}
<div id="panel-kembali" style="display:none">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-undo" style="color:var(--info)"></i> Pengajuan Pengembalian Buku</span>
            <span class="badge badge-info">{{ $returnRequests->total() }} menunggu</span>
        </div>
        @if($returnRequests->isEmpty())
            <div class="empty-state"><i class="fas fa-check-circle" style="color:var(--success)"></i><p>Tidak ada pengajuan pengembalian</p></div>
        @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Kode</th><th>Buku</th><th>Anggota</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Keterlambatan</th><th>Est. Denda</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($returnRequests as $loan)
                    @php
                        $today     = \Carbon\Carbon::today();
                        $isLate    = $today->gt($loan->due_date);
                        $lateDays  = $isLate ? $loan->due_date->diffInDays($today) : 0;
                        $estFine   = $lateDays * 1000;
                    @endphp
                    <tr>
                        <td style="font-family:monospace;font-size:12px">{{ $loan->loan_code }}</td>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ Str::limit($loan->book->title, 28) }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                        </td>
                        <td>
                            <div style="font-weight:500;font-size:13px">{{ $loan->member->name }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $loan->member->member_code }}</div>
                            @if($loan->member->phone)
                            <div style="font-size:11px;color:var(--text-muted)">
                                <i class="fas fa-phone" style="width:11px"></i> {{ $loan->member->phone }}
                            </div>
                            @endif
                            @if($loan->member->address)
                            <div style="font-size:11px;color:var(--text-muted);max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $loan->member->address }}">
                                <i class="fas fa-map-marker-alt" style="width:11px"></i> {{ $loan->member->address }}
                            </div>
                            @endif
                        </td>
                        <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td style="font-size:13px;color:{{ $isLate ? 'var(--danger)' : 'inherit' }}">
                            {{ $loan->due_date->format('d M Y') }}
                        </td>
                        <td>
                            @if($isLate)
                                <span class="badge badge-danger">+{{ $lateDays }} hari</span>
                            @else
                                <span class="badge badge-success">Tepat waktu</span>
                            @endif
                        </td>
                        <td style="font-size:13px;font-weight:600;color:{{ $estFine > 0 ? 'var(--danger)' : 'var(--success)' }}">
                            {{ $estFine > 0 ? 'Rp '.number_format($estFine,0,',','.') : '-' }}
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap">
                                {{-- Konfirmasi pengembalian --}}
                                <form method="POST" action="{{ route('loans.confirm-return', $loan) }}"
                                    onsubmit="return confirm('Konfirmasi pengembalian buku ini?{{ $estFine > 0 ? " Denda: Rp ".number_format($estFine,0,",",".") : "" }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check-double"></i> Konfirmasi
                                    </button>
                                </form>
                                {{-- Tolak pengajuan --}}
                                <button type="button" class="btn btn-secondary btn-sm"
                                    onclick="document.getElementById('reject-ret-{{ $loan->id }}').classList.toggle('hidden')">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </div>
                            <form method="POST" action="{{ route('loans.reject-return', $loan) }}"
                                id="reject-ret-{{ $loan->id }}" class="hidden"
                                style="margin-top:8px;padding:10px;background:#f1f5f9;border-radius:8px">
                                @csrf
                                <input type="text" name="reason" class="form-control" style="font-size:12px;margin-bottom:6px" placeholder="Alasan penolakan...">
                                <button type="submit" class="btn btn-secondary btn-sm" style="width:100%">Konfirmasi Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($returnRequests->hasPages())
        <div style="padding:16px 24px;border-top:1px solid var(--border)">{{ $returnRequests->links('pagination::bootstrap-5') }}</div>
        @endif
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>.hidden{display:none!important}</style>
@endpush

@push('scripts')
<script>
function showTab(tab) {
    document.getElementById('panel-pinjam').style.display  = tab === 'pinjam'  ? 'block' : 'none';
    document.getElementById('panel-kembali').style.display = tab === 'kembali' ? 'block' : 'none';

    const tp = document.getElementById('tab-pinjam');
    const tk = document.getElementById('tab-kembali');
    if (tab === 'pinjam') {
        tp.style.borderBottomColor = 'var(--primary)'; tp.style.color = 'var(--primary)';
        tk.style.borderBottomColor = 'transparent';    tk.style.color = 'var(--text-muted)';
    } else {
        tk.style.borderBottomColor = 'var(--primary)'; tk.style.color = 'var(--primary)';
        tp.style.borderBottomColor = 'transparent';    tp.style.color = 'var(--text-muted)';
    }
}

// Auto-switch ke tab pengembalian jika ada return_requests
@if($returnRequests->total() > 0 && $pending->total() === 0)
showTab('kembali');
@endif
</script>
@endpush
