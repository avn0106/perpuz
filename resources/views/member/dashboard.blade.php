@extends('member.layouts.app')
@section('title','Beranda')

@section('content')

{{-- Hero --}}
<div style="background:linear-gradient(135deg,#4c1d95,#7c3aed,#a78bfa);border-radius:16px;padding:28px 32px;margin-bottom:24px;color:#fff;display:flex;align-items:center;justify-content:space-between;overflow:hidden;position:relative">
    <div style="position:absolute;right:-20px;top:-20px;width:180px;height:180px;background:rgba(255,255,255,.06);border-radius:50%"></div>
    <div style="position:absolute;right:60px;bottom:-40px;width:120px;height:120px;background:rgba(255,255,255,.04);border-radius:50%"></div>
    <div style="position:relative;z-index:1">
        <div style="font-size:13px;opacity:.75;margin-bottom:6px">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</div>
        <h1 style="font-size:22px;font-weight:800;margin-bottom:4px">Halo, {{ Str::words($member->name,2,'') }}! 👋</h1>
        <p style="font-size:13px;opacity:.8">Kode Anggota: <strong>{{ $member->member_code }}</strong></p>
    </div>
    <div style="position:relative;z-index:1;display:flex;gap:10px">
        <a href="{{ route('member.loans.create') }}" style="display:flex;align-items:center;gap:6px;padding:9px 18px;background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3);border-radius:9px;color:#fff;text-decoration:none;font-size:13px;font-weight:600;backdrop-filter:blur(4px);transition:.2s" onmouseover="this.style.background='rgba(255,255,255,.3)'" onmouseout="this.style.background='rgba(255,255,255,.2)'">
            <i class="fas fa-plus"></i> Pinjam Buku
        </a>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px">
    @php
        $stats = [
            ['icon'=>'fa-hand-holding-heart','color'=>'#7c3aed','bg'=>'#f5f3ff','val'=>$activeLoans->count(),'label'=>'Sedang Dipinjam'],
            ['icon'=>'fa-clock','color'=>'#d97706','bg'=>'#fffbeb','val'=>$pendingLoans->count(),'label'=>'Menunggu Persetujuan'],
            ['icon'=>'fa-check-circle','color'=>'#059669','bg'=>'#ecfdf5','val'=>$totalBorrowed,'label'=>'Total Dipinjam'],
            ['icon'=>'fa-exclamation-triangle','color'=>$overdueCount>0?'#dc2626':'#059669','bg'=>$overdueCount>0?'#fef2f2':'#ecfdf5','val'=>$overdueCount>0?$overdueCount.'x':'✓','label'=>$overdueCount>0?'Terlambat':'Tidak Ada Denda'],
        ];
    @endphp
    @foreach($stats as $s)
    <div class="card" style="padding:16px 18px;display:flex;align-items:center;gap:12px">
        <div style="width:44px;height:44px;border-radius:11px;background:{{ $s['bg'] }};color:{{ $s['color'] }};display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0">
            <i class="fas {{ $s['icon'] }}"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800;color:{{ $s['color'] }};line-height:1">{{ $s['val'] }}</div>
            <div style="font-size:11.5px;color:var(--muted);margin-top:2px;font-weight:500">{{ $s['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Alert overdue --}}
@if($overdueCount > 0)
<div class="alert alert-danger" style="margin-bottom:24px">
    <i class="fas fa-exclamation-triangle"></i>
    <div><strong>Perhatian!</strong> Anda memiliki {{ $overdueCount }} buku terlambat. Denda berjalan Rp 1.000/hari.</div>
</div>
@endif

{{-- Banner struk terbaru --}}
@if($latestReceipt)
<div style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);border:1.5px solid #a7f3d0;border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;gap:12px">
    <div style="display:flex;align-items:center;gap:12px">
        <div style="width:42px;height:42px;background:#059669;border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;flex-shrink:0">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div style="font-weight:700;font-size:14px;color:#065f46">Pengembalian dikonfirmasi!</div>
            <div style="font-size:13px;color:#047857;margin-top:2px">
                <strong>{{ $latestReceipt->book->title }}</strong> berhasil dikembalikan hari ini.
                @if($latestReceipt->fine > 0)
                    Denda: <strong>Rp {{ number_format($latestReceipt->fine,0,',','.') }}</strong>
                @else
                    Tidak ada denda.
                @endif
            </div>
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0">
        <a href="{{ route('member.loans.receipt', $latestReceipt) }}" target="_blank"
            class="btn btn-sm" style="background:#059669;color:white">
            <i class="fas fa-receipt"></i> Lihat Struk
        </a>
        <a href="{{ route('member.loans.receipt', $latestReceipt) }}" target="_blank"
            class="btn btn-sm" style="background:#dc2626;color:white">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
    </div>
</div>
@endif

<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:20px;margin-bottom:20px">

    {{-- Pinjaman Aktif --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-book" style="color:var(--p)"></i> Pinjaman Aktif</span>
            <a href="{{ route('member.loans.index') }}" class="btn btn-outline btn-sm">Semua</a>
        </div>
        @if($activeLoans->isEmpty() && $pendingLoans->isEmpty())
            <div class="empty-state" style="padding:32px">
                <i class="fas fa-book-open"></i>
                <p>Belum ada pinjaman aktif</p>
                <a href="{{ route('member.loans.create') }}" class="btn btn-primary btn-sm" style="margin-top:12px"><i class="fas fa-plus"></i> Pinjam Sekarang</a>
            </div>
        @else
            @foreach($pendingLoans as $loan)
            <div style="padding:13px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;border-radius:9px;background:#fffbeb;color:#d97706;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-clock"></i></div>
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $loan->book->title }}</div>
                    <div style="font-size:11.5px;color:var(--muted)">Jatuh tempo: {{ $loan->due_date->format('d M Y') }}</div>
                </div>
                <span class="badge badge-warning">Menunggu</span>
            </div>
            @endforeach
            @foreach($activeLoans as $loan)
            <div style="padding:13px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:12px">
                @php $isOv = in_array($loan->status,['overdue']); $isRR = $loan->status==='return_requested'; @endphp
                <div style="width:38px;height:38px;border-radius:9px;background:{{ $isOv?'#fef2f2':($isRR?'#e0f2fe':'#f5f3ff') }};color:{{ $isOv?'#dc2626':($isRR?'#0284c7':'#7c3aed') }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-{{ $isRR?'undo':'book' }}"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $loan->book->title }}</div>
                    <div style="font-size:11.5px;color:{{ $isOv?'#dc2626':'var(--muted)' }}">
                        @if($isRR) Menunggu konfirmasi pengembalian
                        @else Jatuh tempo: {{ $loan->due_date->format('d M Y') }}{{ $isOv?' · +'.($loan->due_date->diffInDays(now())).' hari':'' }}
                        @endif
                    </div>
                </div>
                @if($isOv) <span class="badge badge-danger">Terlambat</span>
                @elseif($isRR) <span class="badge badge-info">Pengajuan Kembali</span>
                @else <span class="badge badge-purple">Dipinjam</span>
                @endif
            </div>
            @endforeach
        @endif
    </div>

    {{-- Bisa Diulas --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-star" style="color:#f59e0b"></i> Beri Ulasan</span>
        </div>
        @if($reviewableBooks->isEmpty())
            <div class="empty-state" style="padding:32px">
                <i class="fas fa-star"></i>
                <p style="font-size:13px">Kembalikan buku untuk bisa memberi ulasan</p>
            </div>
        @else
            @foreach($reviewableBooks as $book)
            <div style="padding:12px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;gap:10px">
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $book->title }}</div>
                    <div style="font-size:11.5px;color:var(--muted)">{{ $book->author }}</div>
                </div>
                <a href="{{ route('member.books.show',$book) }}#ulasan" class="btn btn-sm" style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;flex-shrink:0">
                    <i class="fas fa-star"></i> Ulas
                </a>
            </div>
            @endforeach
        @endif
    </div>
</div>

{{-- Rekomendasi --}}
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-fire" style="color:#f97316"></i> Buku Populer</span>
        <a href="{{ route('member.books.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr)">
        @forelse($recommended as $book)
        <a href="{{ route('member.books.show',$book) }}" style="text-decoration:none;color:inherit;padding:16px 18px;border-right:1px solid #f3f4f6;transition:.2s" onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
            <div style="width:44px;height:56px;background:linear-gradient(135deg,#f5f3ff,#ede9fe);border-radius:8px;display:flex;align-items:center;justify-content:center;margin-bottom:10px;color:#7c3aed;font-size:20px">
                <i class="fas fa-book"></i>
            </div>
            <div style="font-weight:700;font-size:13px;line-height:1.4;margin-bottom:3px">{{ Str::limit($book->title,28) }}</div>
            <div style="font-size:11.5px;color:var(--muted);margin-bottom:8px">{{ $book->author }}</div>
            <div style="display:flex;align-items:center;gap:6px">
                @if(($book->stock - ($book->active_loans_count??0)) > 0)
                    <span class="badge badge-success" style="font-size:10.5px">Tersedia</span>
                @else
                    <span class="badge badge-secondary" style="font-size:10.5px">Habis</span>
                @endif
                @if($book->average_rating > 0)
                    <span style="font-size:11px;color:#f59e0b;font-weight:600"><i class="fas fa-star"></i> {{ $book->average_rating }}</span>
                @endif
            </div>
        </a>
        @empty
        <div style="grid-column:span 4;padding:30px;text-align:center;color:var(--muted)">Belum ada buku</div>
        @endforelse
    </div>
</div>

@endsection

@push('styles')
<style>
@media(max-width:900px){
    div[style*="grid-template-columns:1.4fr 1fr"]{grid-template-columns:1fr!important}
    div[style*="grid-template-columns:repeat(4,1fr)"]{grid-template-columns:repeat(2,1fr)!important}
    div[style*="grid-template-columns:repeat(4,1fr);gap:14px"]{grid-template-columns:repeat(2,1fr)!important}
}
@media(max-width:500px){
    div[style*="grid-template-columns:repeat(4,1fr)"]{grid-template-columns:1fr 1fr!important}
}
</style>
@endpush
