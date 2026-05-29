@extends('member.layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div style="max-width:600px">
    <div style="margin-bottom:20px">
        <a href="{{ route('member.loans.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-hand-holding-heart" style="color:var(--primary)"></i> Ajukan Peminjaman Buku</span>
        </div>
        <div class="card-body">

            {{-- Info batas --}}
            @php $activeLoanCount = Auth::user()->member->activeLoans()->count() + Auth::user()->member->pendingLoans()->count() @endphp
            <div style="background:var(--primary-light);border:1px solid #ddd6fe;border-radius:9px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:var(--primary)">
                <i class="fas fa-info-circle"></i>
                Anda dapat meminjam maksimal <strong>3 buku</strong> sekaligus.
                Saat ini: <strong>{{ $activeLoanCount }}/3</strong> buku.
                Denda keterlambatan: <strong>Rp 1.000/hari</strong>.
            </div>

            @if($activeLoanCount >= 3)
            <div class="alert alert-danger">
                <i class="fas fa-ban"></i>
                Anda sudah mencapai batas maksimal peminjaman. Kembalikan buku terlebih dahulu.
            </div>
            @else

            <form method="POST" action="{{ route('member.loans.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Pilih Buku <span style="color:red">*</span></label>
                    @if($book)
                        {{-- Buku sudah dipilih dari halaman detail --}}
                        <div style="padding:12px 14px;background:var(--bg);border-radius:9px;border:1px solid var(--border);display:flex;align-items:center;gap:12px;margin-bottom:8px">
                            <div style="width:40px;height:40px;background:var(--primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary)">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:14px">{{ $book->title }}</div>
                                <div style="font-size:12px;color:var(--text-muted)">{{ $book->author }} · Tersedia: {{ $book->available_stock }}</div>
                            </div>
                        </div>
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <a href="{{ route('member.loans.create') }}" style="font-size:12px;color:var(--primary)">Pilih buku lain</a>
                    @else
                        <select name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($books as $b)
                                <option value="{{ $b->id }}" {{ old('book_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->title }} — {{ $b->author }} (Tersedia: {{ $b->available_stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Pengembalian <span style="color:red">*</span></label>
                    <input type="date" name="due_date"
                        class="form-control @error('due_date') is-invalid @enderror"
                        value="{{ old('due_date', \Carbon\Carbon::today()->addDays(7)->format('Y-m-d')) }}"
                        min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                        max="{{ \Carbon\Carbon::today()->addDays(30)->format('Y-m-d') }}"
                        required>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                        Maksimal 30 hari dari hari ini ({{ \Carbon\Carbon::today()->addDays(30)->format('d M Y') }})
                    </div>
                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Catatan untuk petugas...">{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div style="background:var(--warning-light);border:1px solid #fde68a;border-radius:8px;padding:12px 14px;margin-bottom:20px;font-size:13px;color:var(--warning)">
                    <i class="fas fa-exclamation-triangle"></i>
                    Permintaan Anda akan diproses oleh petugas. Buku bisa diambil setelah mendapat persetujuan.
                </div>

                <div style="display:flex;gap:10px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Permintaan
                    </button>
                    <a href="{{ route('member.loans.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
