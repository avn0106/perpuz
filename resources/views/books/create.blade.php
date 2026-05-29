@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('breadcrumb', 'Koleksi › Buku › Tambah')

@section('content')
<div class="card" style="max-width:820px">
    <div class="card-header">
        <span class="card-title">Form Tambah Buku</span>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="display:grid;grid-template-columns:200px 1fr;gap:28px;align-items:start;margin-bottom:24px">

                {{-- Cover Upload --}}
                <div>
                    <label class="form-label">Cover Buku</label>
                    <div id="coverPreviewWrap" style="width:100%;aspect-ratio:2/3;border:2px dashed var(--border);border-radius:10px;overflow:hidden;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:.2s;position:relative"
                        onclick="document.getElementById('cover_image').click()"
                        ondragover="event.preventDefault();this.style.borderColor='var(--primary)'"
                        ondragleave="this.style.borderColor='var(--border)'"
                        ondrop="handleDrop(event)">
                        <img id="coverPreview" src="" alt="Preview" style="display:none;width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                        <div id="coverPlaceholder" style="text-align:center;padding:16px;color:var(--text-muted)">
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
                    <button type="button" id="removeCoverBtn" onclick="removeCover()" style="display:none;width:100%;margin-top:8px;padding:6px;background:#fef2f2;border:1px solid #fecaca;border-radius:7px;color:var(--danger);font-size:12px;cursor:pointer;font-family:inherit">
                        <i class="fas fa-times"></i> Hapus Foto
                    </button>
                </div>

                {{-- Info Utama --}}
                <div>
                    <div class="form-group">
                        <label class="form-label">Judul Buku <span style="color:red">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" placeholder="Masukkan judul buku" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pengarang <span style="color:red">*</span></label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                            value="{{ old('author') }}" placeholder="Nama pengarang" required>
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kategori <span style="color:red">*</span></label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                                value="{{ old('stock', 1) }}" min="1" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info Tambahan --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                        value="{{ old('isbn') }}" placeholder="978-xxx-xxx-xxx-x">
                    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                        value="{{ old('publisher') }}" placeholder="Nama penerbit">
                    @error('publisher')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="published_year" class="form-control @error('published_year') is-invalid @enderror"
                        value="{{ old('published_year') }}" placeholder="{{ date('Y') }}" min="1000" max="{{ date('Y') }}">
                    @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                    placeholder="Sinopsis atau deskripsi buku...">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Buku</button>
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
    document.getElementById('coverPreview').src = '';
    document.getElementById('coverPreview').style.display = 'none';
    document.getElementById('coverPlaceholder').style.display = 'block';
    document.getElementById('removeCoverBtn').style.display = 'none';
    document.getElementById('coverPreviewWrap').style.borderStyle = 'dashed';
    document.getElementById('coverPreviewWrap').style.borderColor = 'var(--border)';
}

function handleDrop(e) {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cover_image').files = dt.files;
        previewCover(document.getElementById('cover_image'));
    }
    e.currentTarget.style.borderColor = 'var(--border)';
}
</script>
@endpush
