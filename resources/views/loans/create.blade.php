@extends('layouts.app')

@section('title', 'Catat Peminjaman')
@section('page-title', 'Catat Peminjaman')
@section('breadcrumb', 'Sirkulasi › Peminjaman › Tambah')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <span class="card-title">Form Peminjaman Buku</span>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('loans.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Pilih Buku <span style="color:red">*</span></label>
                <select name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} — {{ $book->author }}
                            (Tersedia: {{ $book->available_stock }})
                        </option>
                    @endforeach
                </select>
                @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Pilih Anggota <span style="color:red">*</span></label>
                <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->member_code }})
                        </option>
                    @endforeach
                </select>
                @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tanggal Pinjam <span style="color:red">*</span></label>
                    <input type="date" name="loan_date" class="form-control @error('loan_date') is-invalid @enderror"
                        value="{{ old('loan_date', date('Y-m-d')) }}" required>
                    @error('loan_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Jatuh Tempo <span style="color:red">*</span></label>
                    <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
                        value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required>
                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                    placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="background:var(--warning-light);border:1px solid #fde68a;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:var(--warning)">
                <i class="fas fa-info-circle"></i>
                Denda keterlambatan: <strong>Rp 1.000 per hari</strong> setelah jatuh tempo.
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Catat Peminjaman
                </button>
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
