@extends('layouts.app')
@section('title','Laporan Buku')
@section('page-title','Laporan Buku')
@section('breadcrumb','Laporan › Buku')

@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book"></i></div>
        <div><div class="stat-value">{{ $totalBooks }}</div><div class="stat-label">Total Judul</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-layer-group"></i></div>
        <div><div class="stat-value">{{ $totalStock }}</div><div class="stat-label">Total Stok</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-hand-holding-heart"></i></div>
        <div><div class="stat-value">{{ $totalBorrowed }}</div><div class="stat-label">Sedang Dipinjam</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;color:#059669"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $totalReturned }}</div><div class="stat-label">Total Dikembalikan</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Laporan Koleksi Buku</span>
        <div style="display:flex;gap:8px">
            <button onclick="window.print()" class="btn btn-success btn-sm"><i class="fas fa-print"></i> Cetak</button>
            <button onclick="savePDF()" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</button>
        </div>
    </div>

    <div style="padding:14px 20px;border-bottom:1px solid var(--border)">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
            <div style="position:relative;flex:1;min-width:200px">
                <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
                <input type="text" name="search" class="form-control" style="padding-left:32px"
                    placeholder="Cari judul atau pengarang..." value="{{ request('search') }}">
            </div>
            <select name="category" class="form-control" style="min-width:150px">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category')===$cat?'selected':'' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search','category']))
                <a href="{{ route('reports.books') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Judul Buku</th><th>Pengarang</th><th>Kategori</th>
                    <th>Stok</th><th>Tersedia</th><th>Total Pinjam</th><th>Dikembalikan</th><th>Rating</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">{{ $books->firstItem()+$loop->index }}</td>
                    <td>
                        <a href="{{ route('books.show',$book) }}" style="font-weight:600;font-size:13px;color:var(--text);text-decoration:none">{{ $book->title }}</a>
                        @if($book->isbn)<div style="font-size:11px;color:var(--text-muted)">{{ $book->isbn }}</div>@endif
                    </td>
                    <td style="font-size:13px">{{ $book->author }}</td>
                    <td><span class="badge badge-info">{{ $book->category }}</span></td>
                    <td style="font-size:13px;font-weight:600">{{ $book->stock }}</td>
                    <td>
                        @php $avail=$book->stock-($book->active_loans_count??0) @endphp
                        @if($avail>0)<span class="badge badge-success">{{ $avail }}</span>
                        @else<span class="badge badge-danger">Habis</span>@endif
                    </td>
                    <td style="font-size:13px;font-weight:600;color:var(--primary)">{{ $book->loans_count }}</td>
                    <td style="font-size:13px">{{ $book->returned_count }}</td>
                    <td>
                        @if($book->reviews_avg_rating)
                            <div style="display:flex;align-items:center;gap:4px">
                                <i class="fas fa-star" style="color:#f59e0b;font-size:12px"></i>
                                <span style="font-size:13px;font-weight:600">{{ number_format($book->reviews_avg_rating,1) }}</span>
                            </div>
                        @else<span style="color:var(--text-muted);font-size:12px">-</span>@endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9"><div class="empty-state"><i class="fas fa-book"></i><p>Tidak ada data</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border)">{{ $books->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

{{-- Tanda tangan --}}
<div class="ttd-wrap">
    <div style="text-align:center;margin-bottom:10px">
        <div style="font-size:14px;font-weight:700">BukuHub — Platform Perpustakaan Digital</div>
        <div style="font-size:11px;color:#64748b;margin-top:3px">
            Laporan Koleksi Buku &nbsp;|&nbsp; Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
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
    .card{box-shadow:none!important;border:1px solid #ccc!important}
    body{background:white!important}
    .ttd-wrap{display:block!important;margin-top:32px;padding:20px 0 0}
    @page{size:A4;margin:1cm}
}
</style>
@endpush

@push('scripts')
<script>
function savePDF(){
    document.title='Laporan-Buku-{{ \Carbon\Carbon::now()->format("Ymd") }}';
    window.print();
}
</script>
@endpush
