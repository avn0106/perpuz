@extends('member.layouts.app')
@section('title', $book->title)

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('member.books.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">
        <i class="fas fa-arrow-left"></i> Kembali ke Katalog
    </a>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:28px;align-items:start">

    {{-- Cover & Info Singkat --}}
    <div>
        <div style="height:320px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;overflow:hidden">
            @if($book->cover_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_image) }}"
                    alt="{{ $book->title }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <i class="fas fa-book" style="font-size:80px;opacity:.2;color:#374151"></i>
            @endif
        </div>

        {{-- Status & Aksi --}}
        @if($alreadyBorrowing)
            <div class="alert alert-info" style="margin-bottom:12px;font-size:13px">
                <i class="fas fa-info-circle"></i> Anda sedang meminjam buku ini
            </div>
        @elseif($alreadyPending)
            <div class="alert alert-warning" style="margin-bottom:12px;font-size:13px">
                <i class="fas fa-clock"></i> Permintaan Anda sedang menunggu persetujuan
            </div>
            <form method="POST" action="{{ route('member.loans.cancel', Auth::user()->member->pendingLoans()->where('book_id',$book->id)->first()) }}">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width:100%" onclick="return confirm('Batalkan permintaan ini?')">
                    <i class="fas fa-times"></i> Batalkan Permintaan
                </button>
            </form>
        @elseif($book->isAvailable())
            <a href="{{ route('member.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary" style="width:100%;justify-content:center">
                <i class="fas fa-hand-holding-heart"></i> Pinjam Buku Ini
            </a>
        @else
            <button class="btn" style="width:100%;justify-content:center;background:#f1f5f9;color:var(--text-muted);cursor:not-allowed" disabled>
                <i class="fas fa-times-circle"></i> Stok Habis
            </button>
        @endif

        {{-- Info stok --}}
        <div style="margin-top:14px;padding:12px 14px;background:var(--bg);border-radius:9px;font-size:13px">
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--border)">
                <span style="color:var(--text-muted)">Total Stok</span>
                <span style="font-weight:600">{{ $book->stock }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:5px 0">
                <span style="color:var(--text-muted)">Tersedia</span>
                <span style="font-weight:600;color:{{ $book->available_stock > 0 ? 'var(--success)' : 'var(--danger)' }}">
                    {{ $book->available_stock }}
                </span>
            </div>
        </div>
    </div>

    {{-- Detail Buku --}}
    <div>
        <div style="margin-bottom:6px">
            <span class="badge badge-secondary">{{ $book->category }}</span>
        </div>
        <h1 style="font-size:26px;font-weight:700;line-height:1.3;margin-bottom:8px">{{ $book->title }}</h1>
        <p style="font-size:16px;color:var(--text-muted);margin-bottom:16px">{{ $book->author }}</p>

        {{-- Rating --}}
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
            <div style="display:flex;gap:2px">
                @for($i=1;$i<=5;$i++)
                    <i class="fas fa-star" style="color:{{ $i <= round($book->average_rating) ? '#fbbf24' : '#e2e8f0' }};font-size:18px"></i>
                @endfor
            </div>
            <span style="font-size:16px;font-weight:700">{{ $book->average_rating > 0 ? $book->average_rating : '-' }}</span>
            <span style="font-size:14px;color:var(--text-muted)">({{ $book->review_count }} ulasan)</span>
        </div>

        {{-- Info detail --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
            @if($book->isbn)
            <div style="padding:10px 14px;background:var(--bg);border-radius:8px">
                <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">ISBN</div>
                <div style="font-size:14px;font-weight:500;margin-top:2px">{{ $book->isbn }}</div>
            </div>
            @endif
            @if($book->publisher)
            <div style="padding:10px 14px;background:var(--bg);border-radius:8px">
                <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Penerbit</div>
                <div style="font-size:14px;font-weight:500;margin-top:2px">{{ $book->publisher }}</div>
            </div>
            @endif
            @if($book->published_year)
            <div style="padding:10px 14px;background:var(--bg);border-radius:8px">
                <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Tahun Terbit</div>
                <div style="font-size:14px;font-weight:500;margin-top:2px">{{ $book->published_year }}</div>
            </div>
            @endif
        </div>

        @if($book->description)
        <div style="margin-bottom:24px">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:8px">Deskripsi</h3>
            <p style="font-size:14px;line-height:1.7;color:var(--text)">{{ $book->description }}</p>
        </div>
        @endif

        {{-- ─── Ulasan ─── --}}
        <div id="ulasan">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:16px">
                Ulasan Pembaca
                <span style="font-size:14px;font-weight:400;color:var(--text-muted)">({{ $book->review_count }})</span>
            </h3>

            {{-- Form ulasan saya --}}
            @if($myReview)
            <div style="background:var(--primary-light);border:1px solid #ddd6fe;border-radius:12px;padding:16px;margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                    <div>
                        <div style="font-weight:600;font-size:14px">Ulasan Anda</div>
                        <div style="display:flex;gap:2px;margin-top:4px">
                            @for($i=1;$i<=5;$i++)
                                <i class="fas fa-star" style="color:{{ $i<=$myReview->rating ? '#fbbf24' : '#e2e8f0' }};font-size:15px"></i>
                            @endfor
                        </div>
                    </div>
                    <div style="display:flex;gap:6px">
                        <button onclick="document.getElementById('editReviewForm').classList.toggle('hidden')" class="btn btn-outline btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="{{ route('member.reviews.destroy', $book) }}" onsubmit="return confirm('Hapus ulasan?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                @if($myReview->comment)
                    <p style="font-size:14px;color:var(--text)">{{ $myReview->comment }}</p>
                @endif

                {{-- Edit form --}}
                <form method="POST" action="{{ route('member.reviews.update', $book) }}" id="editReviewForm" class="hidden" style="margin-top:14px;padding-top:14px;border-top:1px solid #ddd6fe">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        @include('member.books._star_input', ['selected' => $myReview->rating])
                    </div>
                    <div class="form-group">
                        <label class="form-label">Komentar</label>
                        <textarea name="comment" class="form-control" rows="3">{{ $myReview->comment }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </form>
            </div>

            @elseif($canReview)
            <div style="background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:16px;margin-bottom:20px">
                <h4 style="font-size:14px;font-weight:600;margin-bottom:12px">Tulis Ulasan Anda</h4>
                <form method="POST" action="{{ route('member.reviews.store', $book) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Rating <span style="color:red">*</span></label>
                        @include('member.books._star_input', ['selected' => 0])
                        @error('rating')<div class="invalid-feedback" style="display:block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Komentar</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Bagikan pengalaman membaca Anda...">{{ old('comment') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Ulasan
                    </button>
                </form>
            </div>
            @elseif(!auth()->user()->member->hasBorrowed($book->id))
            <div class="alert alert-info" style="margin-bottom:20px;font-size:13px">
                <i class="fas fa-info-circle"></i> Anda hanya bisa mengulas buku yang sudah pernah Anda pinjam dan kembalikan.
            </div>
            @endif

            {{-- Daftar ulasan --}}
            @forelse($book->reviews->sortByDesc('created_at') as $review)
            @if(!$myReview || $review->member_id !== $myReview->member_id)
            <div style="padding:14px 0;border-bottom:1px solid var(--border)">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
                    <div style="width:34px;height:34px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0">
                        {{ strtoupper(substr($review->member->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:14px">{{ $review->member->name }}</div>
                        <div style="display:flex;gap:2px">
                            @for($i=1;$i<=5;$i++)
                                <i class="fas fa-star" style="color:{{ $i<=$review->rating ? '#fbbf24' : '#e2e8f0' }};font-size:12px"></i>
                            @endfor
                            <span style="font-size:12px;color:var(--text-muted);margin-left:6px">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @if($review->comment)
                    <p style="font-size:14px;color:var(--text);line-height:1.6;padding-left:44px">{{ $review->comment }}</p>
                @endif
            </div>
            @endif
            @empty
            <div class="empty-state" style="padding:30px">
                <i class="fas fa-comment-slash"></i>
                <p>Belum ada ulasan untuk buku ini</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.hidden { display: none !important; }
@media(max-width:768px){
    div[style*="grid-template-columns:280px 1fr"] { grid-template-columns:1fr !important }
}
</style>
@endpush
