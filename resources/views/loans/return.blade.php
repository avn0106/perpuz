@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')
@section('breadcrumb', 'Sirkulasi › Peminjaman › Kembalikan')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header">
        <span class="card-title">Proses Pengembalian</span>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <!-- Info Peminjaman -->
        <div style="background:var(--bg);border-radius:10px;padding:16px;margin-bottom:24px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Buku</div>
                    <div style="font-weight:600;margin-top:4px">{{ $loan->book->title }}</div>
                    <div style="font-size:13px;color:var(--text-muted)">{{ $loan->book->author }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Anggota</div>
                    <div style="font-weight:600;margin-top:4px">{{ $loan->member->name }}</div>
                    <div style="font-size:13px;color:var(--text-muted)">{{ $loan->member->member_code }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Tanggal Pinjam</div>
                    <div style="font-weight:500;margin-top:4px">{{ $loan->loan_date->format('d M Y') }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em">Jatuh Tempo</div>
                    <div style="font-weight:500;margin-top:4px;color:{{ $loan->due_date->isPast() ? 'var(--danger)' : 'var(--text)' }}">
                        {{ $loan->due_date->format('d M Y') }}
                        @if($loan->due_date->isPast())
                            <span style="font-size:12px">({{ $loan->due_date->diffInDays(now()) }} hari terlambat)</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('loans.process-return', $loan) }}" id="returnForm">
            @csrf

            <div class="form-group">
                <label class="form-label">Tanggal Pengembalian <span style="color:red">*</span></label>
                <input type="date" name="return_date" id="returnDate"
                    class="form-control @error('return_date') is-invalid @enderror"
                    value="{{ old('return_date', date('Y-m-d')) }}"
                    min="{{ $loan->loan_date->format('Y-m-d') }}"
                    required>
                @error('return_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <!-- Fine Preview -->
            <div id="finePreview" style="padding:14px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;display:none"></div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Konfirmasi Pengembalian
                </button>
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dueDate    = new Date('{{ $loan->due_date->format('Y-m-d') }}');
const returnInput = document.getElementById('returnDate');
const preview     = document.getElementById('finePreview');

function updateFine() {
    const returnDate = new Date(returnInput.value);
    if (!returnInput.value) { preview.style.display = 'none'; return; }

    const diffMs   = returnDate - dueDate;
    const diffDays = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

    if (diffDays > 0) {
        const fine = diffDays * 1000;
        preview.style.display = 'block';
        preview.style.background = '#fef2f2';
        preview.style.border = '1px solid #fecaca';
        preview.style.color = '#dc2626';
        preview.innerHTML = `<i class="fas fa-exclamation-triangle"></i> <strong>Terlambat ${diffDays} hari.</strong> Denda: <strong>Rp ${fine.toLocaleString('id-ID')}</strong>`;
    } else {
        preview.style.display = 'block';
        preview.style.background = '#f0fdf4';
        preview.style.border = '1px solid #bbf7d0';
        preview.style.color = '#16a34a';
        preview.innerHTML = `<i class="fas fa-check-circle"></i> Pengembalian tepat waktu. <strong>Tidak ada denda.</strong>`;
    }
}

returnInput.addEventListener('change', updateFine);
updateFine();
</script>
@endpush
