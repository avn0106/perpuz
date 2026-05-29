@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('breadcrumb', 'Koleksi › Buku › Edit')

@section('content')
<div class="card" style="max-width:820px">
    <div class="card-header">
        <span class="card-title">Edit: {{ $book->title }}</span>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:200px 1fr;gap:28px;align-items:start;margin-bottom:24px">

                {{-- Cover Upload --}}
                <div>
                    <label class="form-label">Cover Buku</label>
                    <div id="coverPreviewWrap" style="width:100%;aspect-ratio:2/3;border:2px {{ $book->cover_image ? 'solid' : 'dashed' }} {{ $book->cover_image ? 'var(--primary)' : 'var(--border)' }};border-radius:10px;overflow:hidden;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:.2s;position:relative"
                        onclick="document.getElementById('cover_image').click()"
                        ondragover="event.preventDefault();this.style.borderColor='var(--primary)'"
                        ondragleave="this.style.borderColor='{{ $book->cover_image ? 'var(--primary)' : 'var(--border)' }}'"
                        ondrop="handleDrop(event)">
                        <img id="coverPreview"
                            src="{{ $book->cover_image ? Storage::url($book->cover_image) : '' }}"
                            alt="Cover"
                            style="display:{{ $book->cover_image ? 'block' : 'none' }};width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                        <div id="coverPlaceholder" style="text-align:center;padding:16px;color:var(--text-muted);display:{{ $book->cover_image ? 'none' : 'block' }}">
                            <i class="fas fa-image" style="font-size:36px;margin-bottom:10px;opacity:.4"></i>
                            <div style="font-size:12px;font-weight:500">Klik atau drag foto</div>
                            <div style="font-size:11px;margin-top:4px;opacity:.7">JPG, PNG, WEBP<br>Maks. 2MB</div>
                        </div>
                    </div>
                    <input type="file" id="cover_image" name="cover_image"
                        accept="image/jpg,image/jpeg,image/png,image/webp"
                        style="display:none" onchange="previewCover(this)">
                    @error('cover_image')
                        <div style="color:var(--danger);font-size:12px;margin-top:4px">{{ $message }}</div>
                    @enderror

                    @if($book->cover_image)
                    <div style="margin-top:8px">
                        <label style="display:flex;align-items:center;gap:7px;font-size:13px;color:var(--danger);cursor:pointer;padding:6px 10px;background:#fef2f2;border:1px solid #fecaca;border-radius:7px">
                            <input type="checkbox" name="remove_cover" value="1" id="removeCoverCheck" onchange="toggleRemoveCover(this)">
                            Hapus cover saat ini
                        </label>
                    </div>
                    @endif

                    <button type="button" id="removeCoverBtn" onclick="removeCover()" style="display:none;width:100%;margin-top:8px;padding:6px;background:#fef2f2;border:1px solid #fecaca;border-radius:7px;color:var(--danger);font-size:12px;cursor:pointer;font-family:inherit">
                        <i class="fas fa-times"></i> Batalkan Pilihan
                    </button>
                </div>

                {{-- Info Utama --}}
                <div>
                    <div class="form-group">
                        <label class="form-label">Judul Buku <span style="color:red">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $book->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pengarang <span style="color:red">*</span></label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                            value="{{ old('author', $book->author) }}" required>
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kategori <span style="color:red">*</span></label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $book->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            <a href="{{ route('categories.index') }}" style="font-size:12px;color:var(--primary);margin-top:5px;display:inline-block">
                                <i class="fas fa-plus"></i> Tambah kategori baru
                            </a>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah Stok <span style="color:red">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                value="{{ old('stock', $book->stock) }}" min="1" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                        value="{{ old('isbn', $book->isbn) }}">
                    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                        value="{{ old('publisher', $book->publisher) }}">
                    @error('publisher')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="published_year" class="form-control @error('published_year') is-invalid @enderror"
                        value="{{ old('published_year', $book->published_year) }}" min="1000" max="{{ date('Y') }}">
                    @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $book->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui Buku</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('coverPreview').src = e.target.result;
            document.getElementById('coverPreview').style.display = 'block';
            document.getElementById('coverPlaceholder').style.display = 'none';
            document.getElementById('removeCoverBtn').style.display = 'block';
            document.getElementById('coverPreviewWrap').style.borderStyle = 'solid';
            document.getElementById('coverPreviewWrap').style.borderColor = 'var(--primary)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeCover() {
    document.getElementById('cover_image').value = '';
    document.getElementById('coverPreview').src = '{{ $book->cover_image ? Storage::url($book->cover_image) : "" }}';
    document.getElementById('coverPreview').style.display = '{{ $book->cover_image ? "block" : "none" }}';
    document.getElementById('coverPlaceholder').style.display = '{{ $book->cover_image ? "none" : "block" }}';
    document.getElementById('removeCoverBtn').style.display = 'none';
}

function toggleRemoveCover(cb) {
    const wrap = document.getElementById('coverPreviewWrap');
    const img  = document.getElementById('coverPreview');
    const ph   = document.getElementById('coverPlaceholder');
    if (cb.checked) {
        img.style.opacity = '0.3';
        wrap.style.borderColor = 'var(--danger)';
        ph.style.display = 'block';
        ph.innerHTML = '<i class="fas fa-trash" style="font-size:28px;margin-bottom:8px;color:var(--danger);opacity:.6"></i><div style="font-size:12px;color:var(--danger)">Cover akan dihapus</div>';
    } else {
        img.style.opacity = '1';
        wrap.style.borderColor = 'var(--primary)';
        ph.style.display = 'none';
    }
}

function handleDrop(e) {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cover_image').files = dt.files;
        previewCover(document.getElementById('cover_image'));
        const cb = document.getElementById('removeCoverCheck');
        if (cb) { cb.checked = false; toggleRemoveCover(cb); }
    }
    e.currentTarget.style.borderColor = 'var(--primary)';
}
</script>
@endpush
