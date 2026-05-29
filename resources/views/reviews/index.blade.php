@extends('layouts.app')
@section('title','Ulasan Buku')
@section('page-title','Ulasan Buku')
@section('breadcrumb','Koleksi › Ulasan')

@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-star"></i></div>
        <div><div class="stat-value">{{ $totalReviews }}</div><div class="stat-label">Total Ulasan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-smile"></i></div>
        <div><div class="stat-value">{{ $avgRating }}</div><div class="stat-label">Rata-rata Rating</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-book"></i></div>
        <div><div class="stat-value">{{ $reviewedBooks }}</div><div class="stat-label">Buku Diulas</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf4ff;color:#9333ea"><i class="fas fa-users"></i></div>
        <div><div class="stat-value">{{ $activeReviewers }}</div><div class="stat-label">Anggota Pengulas</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-star" style="color:#f59e0b"></i> Semua Ulasan</span>
        <span class="badge badge-info">{{ $reviews->total() }} ulasan</span>
    </div>

    {{-- Filter --}}
    <div style="padding:14px 20px;border-bottom:1px solid var(--border)">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <div style="position:relative;flex:1;min-width:200px">
                <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
                <input type="text" name="search" class="form-control" style="padding-left:32px"
                    placeholder="Cari buku atau anggota..." value="{{ request('search') }}">
            </div>
            <select name="rating" class="form-control" style="min-width:130px">
                <option value="">Semua Rating</option>
                @for($i=5;$i>=1;$i--)
                    <option value="{{ $i }}" {{ request('rating')==$i ? 'selected' : '' }}>
                        {{ str_repeat('★',$i) }} {{ $i }} Bintang
                    </option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            @if(request()->hasAny(['search','rating']))
                <a href="{{ route('reviews.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    @if($reviews->isEmpty())
        <div class="empty-state">
            <i class="fas fa-star"></i>
            <p>Belum ada ulasan dari anggota</p>
        </div>
    @else
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $review)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">{{ $reviews->firstItem() + $loop->index }}</td>
                    <td>
                        <a href="{{ route('books.show', $review->book) }}"
                            style="font-weight:600;font-size:13px;color:var(--text);text-decoration:none">
                            {{ Str::limit($review->book->title, 30) }}
                        </a>
                        <div style="font-size:11.5px;color:var(--text-muted)">{{ $review->book->author }}</div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#7c3aed,#a78bfa);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:white;flex-shrink:0">
                                {{ strtoupper(substr($review->member->name,0,1)) }}
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:500">{{ $review->member->name }}</div>
                                <div style="font-size:11px;color:var(--text-muted)">{{ $review->member->member_code }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:4px">
                            @for($i=1;$i<=5;$i++)
                                <i class="fas fa-star" style="font-size:13px;color:{{ $i<=$review->rating ? '#f59e0b' : '#e5e7eb' }}"></i>
                            @endfor
                            <span style="font-size:12px;font-weight:700;color:#92400e;margin-left:4px">{{ $review->rating }}/5</span>
                        </div>
                    </td>
                    <td style="max-width:220px">
                        @if($review->comment)
                            <p style="font-size:13px;color:var(--text);line-height:1.5">
                                {{ Str::limit($review->comment, 80) }}
                            </p>
                        @else
                            <span style="font-size:12px;color:var(--text-muted);font-style:italic">Tidak ada komentar</span>
                        @endif
                    </td>
                    <td style="font-size:12px;color:var(--text-muted);white-space:nowrap">
                        {{ $review->created_at->format('d M Y') }}<br>
                        <span style="font-size:11px">{{ $review->created_at->diffForHumans() }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                            onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus ulasan">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($reviews->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border)">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
    @endif
    @endif
</div>
@endsection
