@extends('member.layouts.app')
@section('title', 'Katalog Buku')

@section('content')
<div style="margin-bottom:24px">
    <h2 style="font-size:22px;font-weight:700">Katalog Buku</h2>
    <p style="color:var(--text-muted);font-size:14px;margin-top:4px">Temukan buku yang ingin Anda pinjam</p>
</div>

{{-- Filter --}}
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px">
    <div style="position:relative;flex:1;min-width:220px">
        <i class="fas fa-search" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:14px"></i>
        <input type="text" name="search" class="form-control" style="padding-left:34px"
            placeholder="Cari judul, pengarang, ISBN..." value="{{ request('search') }}">
    </div>
    <select name="category" class="form-control" style="min-width:160px">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Cari</button>
    @if(request()->hasAny(['search','category']))
        <a href="{{ route('member.books.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

{{-- Grid Buku --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px">
    @forelse($books as $book)
    @php
        $isBorrowing = in_array($book->id, $borrowedBookIds);
        $isPending   = in_array($book->id, $pendingBookIds);
        $available   = ($book->stock - ($book->active_loans_count ?? 0)) > 0;
    @endphp
    <div class="card" style="display:flex;flex-direction:column;overflow:hidden;transition:.2s" onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,.12)'" onmouseout="this.style.boxShadow=''">
        {{-- Cover --}}
        <div style="height:140px;background:linear-gradient(135deg,{{ ['#ede9fe,#ddd6fe','#fce7f3,#fbcfe8','#dbeafe,#bfdbfe','#d1fae5,#a7f3d0','#fef3c7,#fde68a'][crc32($book->title) % 5] }});display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden">
            @if($book->cover_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_image) }}"
                    alt="{{ $book->title }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <i class="fas fa-book" style="font-size:48px;opacity:.25;color:#374151"></i>
            @endif
            <div style="position:absolute;top:10px;right:10px">
                @if($isBorrowing)
                    <span class="badge badge-purple" style="font-size:11px">Dipinjam</span>
                @elseif($isPending)
                    <span class="badge badge-warning" style="font-size:11px">Pending</span>
                @elseif($available)
                    <span class="badge badge-success" style="font-size:11px">Tersedia</span>
                @else
                    <span class="badge badge-secondary" style="font-size:11px">Habis</span>
                @endif
            </div>
        </div>

        <div style="padding:14px;flex:1;display:flex;flex-direction:column">
            <div style="font-weight:600;font-size:14px;line-height:1.4;margin-bottom:4px">{{ Str::limit($book->title, 40) }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px">{{ $book->author }}</div>

            <div style="display:flex;align-items:center;gap:6px;margin-bottom:10px">
                <span class="badge badge-secondary" style="font-size:11px">{{ $book->category }}</span>
                @if($book->reviews_avg_rating)
                    <span style="font-size:12px;color:#fbbf24;font-weight:500">
                        <i class="fas fa-star"></i> {{ number_format($book->reviews_avg_rating, 1) }}
                    </span>
                @endif
            </div>

            <div style="margin-top:auto;display:flex;gap:8px">
                <a href="{{ route('member.books.show', $book) }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center">
                    Detail
                </a>
                @if(!$isBorrowing && !$isPending && $available)
                    <a href="{{ route('member.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center">
                        <i class="fas fa-plus"></i> Pinjam
                    </a>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1">
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <p>Tidak ada buku yang ditemukan</p>
        </div>
    </div>
    @endforelse
</div>

@if($books->hasPages())
<div style="margin-top:24px">{{ $books->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
