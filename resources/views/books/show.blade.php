@extends('layouts.app')

@section('title', $book->title)
@section('page-title', 'Detail Buku')
@section('breadcrumb', 'Koleksi › Buku › Detail')

@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')
<div style="display:grid;grid-template-columns:1fr 1.5fr;gap:24px;align-items:start">
    <!-- Info Buku -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Informasi Buku</span>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endif
        </div>
        <div class="card-body">
            {{-- Cover --}}
            <div style="text-align:center;margin-bottom:20px">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}"
                        style="width:140px;height:200px;object-fit:cover;border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,.15)">
                @else
                    <div style="width:140px;height:200px;background:var(--primary-light);border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-size:52px;color:var(--primary)">
                        <i class="fas fa-book"></i>
                    </div>
                @endif
                <h2 style="font-size:17px;font-weight:700;margin-top:14px;line-height:1.4">{{ $book->title }}</h2>
                <p style="color:var(--text-muted);font-size:14px;margin-top:4px">{{ $book->author }}</p>
            </div>

            <div style="display:flex;flex-direction:column;gap:14px">
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)">ISBN</span>
                    <span style="font-size:13px;font-weight:500">{{ $book->isbn ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)">Penerbit</span>
                    <span style="font-size:13px;font-weight:500">{{ $book->publisher ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)">Tahun Terbit</span>
                    <span style="font-size:13px;font-weight:500">{{ $book->published_year ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)">Kategori</span>
                    <span class="badge badge-info">{{ $book->category }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)">Total Stok</span>
                    <span style="font-size:13px;font-weight:500">{{ $book->stock }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 0">
                    <span style="font-size:13px;color:var(--text-muted)">Tersedia</span>
                    @if($book->available_stock > 0)
                        <span class="badge badge-success">{{ $book->available_stock }} tersedia</span>
                    @else
                        <span class="badge badge-danger">Tidak tersedia</span>
                    @endif
                </div>
            </div>

            @if($book->description)
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
                <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:8px">Deskripsi</div>
                <p style="font-size:14px;line-height:1.6;color:var(--text)">{{ $book->description }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Riwayat Peminjaman</span>
            <span class="badge badge-info">{{ $book->loans->count() }} total</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book->loans->sortByDesc('loan_date') as $loan)
                    <tr>
                        <td style="font-size:13px;font-weight:500">{{ $loan->member->name }}</td>
                        <td style="font-size:13px">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td style="font-size:13px">{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            @if($loan->status === 'returned')
                                <span class="badge badge-success">Kembali</span>
                            @elseif($loan->status === 'overdue')
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-info">Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state" style="padding:30px">
                                <i class="fas fa-history" style="font-size:32px"></i>
                                <p>Belum pernah dipinjam</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:16px">
    <a href="{{ route('books.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Buku
    </a>
</div>
@endsection
