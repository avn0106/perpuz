@extends('member.layouts.app')
@section('title', 'Pinjaman Saya')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 style="font-size:22px;font-weight:700">Pinjaman Saya</h2>
        <p style="color:var(--text-muted);font-size:14px;margin-top:4px">Riwayat dan status semua peminjaman Anda</p>
    </div>
    <a href="{{ route('member.loans.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajukan Pinjam
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                @php
                    $badgeMap = [
                        'pending'          => ['badge-warning',   'Menunggu Persetujuan'],
                        'borrowed'         => ['badge-purple',    'Dipinjam'],
                        'return_requested' => ['badge-info',      'Pengajuan Kembali'],
                        'returned'         => ['badge-success',   'Dikembalikan'],
                        'overdue'          => ['badge-danger',    'Terlambat'],
                        'rejected'         => ['badge-secondary', 'Ditolak'],
                    ];
                    [$badgeClass, $badgeLabel] = $badgeMap[$loan->status] ?? ['badge-secondary', $loan->status];
                @endphp
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:var(--text-muted)">{{ $loan->loan_code }}</td>
                    <td>
                        <a href="{{ route('member.books.show', $loan->book) }}"
                            style="font-weight:500;font-size:13px;color:var(--text);text-decoration:none">
                            {{ Str::limit($loan->book->title, 28) }}
                        </a>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                    </td>
                    <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                    <td style="font-size:13px;color:{{ !in_array($loan->status,['returned','rejected','pending']) && $loan->due_date->isPast() ? 'var(--danger)' : 'inherit' }}">
                        {{ $loan->due_date->format('d M Y') }}
                        @if(!in_array($loan->status,['returned','rejected','pending']) && $loan->due_date->isPast())
                            <div style="font-size:11px;font-weight:600">+{{ $loan->due_date->diffInDays(now()) }} hari</div>
                        @endif
                    </td>
                    <td style="font-size:13px">{{ $loan->return_date ? $loan->return_date->format('d M Y') : '-' }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span></td>
                    <td style="font-size:13px">
                        @if($loan->fine > 0)
                            <span style="color:var(--danger);font-weight:600">Rp {{ number_format($loan->fine,0,',','.') }}</span>
                        @elseif(in_array($loan->status,['borrowed','overdue','return_requested']) && $loan->due_date->isPast())
                            <span style="color:var(--danger);font-size:12px">
                                Rp {{ number_format($loan->calculateFine(),0,',','.') }}*
                            </span>
                        @else
                            <span style="color:var(--text-muted)">-</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">

                            {{-- Batalkan pengajuan pinjam --}}
                            @if($loan->status === 'pending')
                                <form method="POST" action="{{ route('member.loans.cancel', $loan) }}"
                                    onsubmit="return confirm('Batalkan permintaan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i> Batal
                                    </button>
                                </form>

                            {{-- Ajukan pengembalian --}}
                            @elseif(in_array($loan->status, ['borrowed', 'overdue']))
                                <form method="POST" action="{{ route('member.loans.request-return', $loan) }}"
                                    onsubmit="return confirm('Ajukan pengembalian buku ini? Petugas akan mengkonfirmasi.')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm"
                                        style="background:#0284c7;color:white;border:none">
                                        <i class="fas fa-undo-alt"></i> Kembalikan
                                    </button>
                                </form>

                            {{-- Menunggu konfirmasi pengembalian --}}
                            @elseif($loan->status === 'return_requested')
                                <div style="display:flex;flex-direction:column;gap:5px">
                                    <span style="display:inline-flex;align-items:center;gap:5px;font-size:11.5px;color:#0284c7;font-weight:600;background:#e0f2fe;padding:3px 9px;border-radius:20px;border:1px solid #bae6fd">
                                        <i class="fas fa-clock"></i> Menunggu konfirmasi
                                    </span>
                                    <form method="POST" action="{{ route('member.loans.cancel-return', $loan) }}"
                                        onsubmit="return confirm('Batalkan pengajuan pengembalian?')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    </form>
                                </div>

                            {{-- Beri ulasan + Cetak Bukti --}}
                            @elseif($loan->status === 'returned')
                                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                                    <a href="{{ route('member.loans.receipt', $loan) }}" target="_blank"
                                        class="btn btn-sm"
                                        style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0">
                                        <i class="fas fa-file-alt"></i> Bukti
                                    </a>
                                    @if(!Auth::user()->member->hasReviewed($loan->book_id))
                                        <a href="{{ route('member.books.show', $loan->book) }}#ulasan"
                                            class="btn btn-sm"
                                            style="background:var(--warning-light);color:var(--warning);border:1px solid #fde68a">
                                            <i class="fas fa-star"></i> Ulas
                                        </a>
                                    @else
                                        <span style="font-size:12px;color:var(--success)">
                                            <i class="fas fa-check"></i> Diulas
                                        </span>
                                    @endif
                                </div>
                            @endif

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <p>Belum ada riwayat peminjaman</p>
                            <a href="{{ route('member.loans.create') }}" class="btn btn-primary btn-sm" style="margin-top:12px">
                                <i class="fas fa-plus"></i> Ajukan Pinjam
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($loans->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border)">
        {{ $loans->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@if($loans->isNotEmpty())
<div style="margin-top:10px;font-size:12px;color:var(--text-muted)">
    * Estimasi denda berjalan (Rp 1.000/hari), belum final hingga dikonfirmasi petugas.
</div>
@endif
@endsection
