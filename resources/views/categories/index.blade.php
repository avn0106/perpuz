@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('page-title', 'Kategori Buku')
@section('breadcrumb', 'Koleksi › Kategori')

@section('content')
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">

    {{-- Daftar Kategori --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Kategori</span>
            <span class="badge badge-info">{{ $categories->count() }} kategori</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $i => $cat)
                    <tr>
                        <td style="color:var(--text-muted);font-size:13px">{{ $i + 1 }}</td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:8px">
                                <span style="width:10px;height:10px;border-radius:50%;background:{{ ['#3b82f6','#8b5cf6','#ec4899','#f97316','#10b981','#06b6d4','#f59e0b','#ef4444','#6366f1','#84cc16'][$i % 10] }};flex-shrink:0"></span>
                                <span style="font-weight:500">{{ $cat->name }}</span>
                            </span>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">
                            {{ $cat->description ?? '-' }}
                        </td>
                        <td>
                            @if($cat->books_count > 0)
                                <a href="{{ route('books.index', ['category' => $cat->name]) }}"
                                    class="badge badge-info" style="text-decoration:none">
                                    {{ $cat->books_count }} buku
                                </a>
                            @else
                                <span style="font-size:13px;color:var(--text-muted)">0 buku</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px">
                                {{-- Edit --}}
                                <button type="button"
                                    onclick="openEdit({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description ?? '') }}')"
                                    class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                {{-- Hapus --}}
                                @if($cat->books_count === 0)
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                                    onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <button class="btn btn-secondary btn-sm btn-icon" disabled
                                    title="Tidak bisa dihapus — masih ada buku" style="opacity:.4;cursor:not-allowed">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-tags"></i>
                                <p>Belum ada kategori</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar: Tambah + Edit --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Form Tambah --}}
        <div class="card" id="addForm">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-plus-circle" style="color:var(--primary)"></i> Tambah Kategori</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Kategori <span style="color:red">*</span></label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Fiksi, Sains..." required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                            placeholder="Deskripsi singkat kategori..." rows="2">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">
                        <i class="fas fa-plus"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>

        {{-- Form Edit (hidden by default) --}}
        <div class="card" id="editForm" style="display:none;border-color:var(--warning)">
            <div class="card-header" style="background:#fffbeb">
                <span class="card-title"><i class="fas fa-edit" style="color:var(--warning)"></i> Edit Kategori</span>
                <button onclick="closeEdit()" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:18px">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body">
                <form method="POST" id="editFormEl" action="">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nama Kategori <span style="color:red">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="editDesc" class="form-control" rows="2"></textarea>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-warning" style="flex:1">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <button type="button" onclick="closeEdit()" class="btn btn-secondary">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info --}}
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 16px;font-size:13px;color:#166534">
            <div style="font-weight:600;margin-bottom:6px"><i class="fas fa-info-circle"></i> Catatan</div>
            <ul style="padding-left:16px;line-height:1.8">
                <li>Kategori yang masih digunakan buku tidak bisa dihapus</li>
                <li>Mengedit nama kategori akan otomatis memperbarui semua buku terkait</li>
            </ul>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function openEdit(id, name, desc) {
    document.getElementById('editFormEl').action = '/categories/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editDesc').value  = desc;
    document.getElementById('editForm').style.display = 'block';
    document.getElementById('editForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function closeEdit() {
    document.getElementById('editForm').style.display = 'none';
}
</script>
@endpush
