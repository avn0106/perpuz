@extends('layouts.app')

@section('title', 'Daftar Buku')
@section('page-title', 'Daftar Buku')
@section('breadcrumb', 'Koleksi › Buku')

@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Koleksi Buku</span>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
        @endif
    </div>
    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="search-bar" style="margin-bottom:20px">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari judul, pengarang, ISBN..."
                    value="{{ request('search') }}">
            </div>
            <select name="category" class="form-control" style="min-width:160px">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Tersedia</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">{{ $books->firstItem() + $loop->index }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px">
                            {{-- Cover thumbnail --}}
                            <div style="width:36px;height:48px;border-radius:5px;overflow:hidden;flex-shrink:0;background:#f1f5f9;border:1px solid var(--border)">
                                @if($book->cover_image)
                                    <img src="{{ Storage::url($book->cover_image) }}" alt="cover"
                                        style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#cbd5e1">
                                        <i class="fas fa-book" style="font-size:14px"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight:500">{{ $book->title }}</div>
                                @if($book->isbn)
                                    <div style="font-size:12px;color:var(--text-muted)">ISBN: {{ $book->isbn }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $book->author }}</td>
                    <td><span class="badge badge-info">{{ $book->category }}</span></td>
                    <td>{{ $book->published_year ?? '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        @if($book->available_stock > 0)
                            <span class="badge badge-success">{{ $book->available_stock }} tersedia</span>
                        @else
                            <span class="badge badge-danger">Habis</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}"
                                onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-book"></i>
                            <p>Belum ada buku. @if(Auth::user()->role === 'admin')<a href="{{ route('books.create') }}">Tambah buku pertama</a>@endif</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
