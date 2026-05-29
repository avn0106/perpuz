@extends('layouts.app')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User')
@section('breadcrumb', 'Pengaturan › User › Tambah')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <span class="card-title">Form Tambah User</span>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span style="color:red">*</span></label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="email@contoh.com" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password <span style="color:red">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Min. 8 karakter" required>
                        <button type="button" onclick="togglePass('password','eyePass')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                            <i class="fas fa-eye" id="eyePass"></i>
                        </button>
                    </div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password <span style="color:red">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="passwordConf"
                            class="form-control" placeholder="Ulangi password" required>
                        <button type="button" onclick="togglePass('passwordConf','eyeConf')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                            <i class="fas fa-eye" id="eyeConf"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Role <span style="color:red">*</span></label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="staff" {{ old('role', 'staff') === 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div style="display:flex;align-items:center;gap:10px;margin-top:10px">
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                        <span style="font-size:14px" id="statusLabel">Aktif</span>
                    </div>
                </div>
            </div>

            {{-- Role info --}}
            <div style="background:var(--bg);border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:13px">
                <div style="font-weight:600;margin-bottom:8px;color:var(--text-muted)">
                    <i class="fas fa-info-circle"></i> Keterangan Role
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <div><span class="badge badge-info" style="margin-right:8px">Administrator</span> Akses penuh ke semua fitur termasuk manajemen user</div>
                    <div><span class="badge badge-secondary" style="margin-right:8px">Staff</span> Akses ke buku, anggota, dan peminjaman</div>
                </div>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan User
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.toggle-switch { position:relative;display:inline-block;width:44px;height:24px }
.toggle-switch input { opacity:0;width:0;height:0 }
.toggle-slider {
    position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;
    background:#cbd5e1;border-radius:24px;transition:.3s;
}
.toggle-slider:before {
    position:absolute;content:"";height:18px;width:18px;left:3px;bottom:3px;
    background:white;border-radius:50%;transition:.3s;
}
input:checked + .toggle-slider { background:var(--success); }
input:checked + .toggle-slider:before { transform:translateX(20px); }
</style>
@endpush

@push('scripts')
<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

const toggle = document.querySelector('input[name="is_active"]');
const label  = document.getElementById('statusLabel');
toggle.addEventListener('change', () => {
    label.textContent = toggle.checked ? 'Aktif' : 'Nonaktif';
});
</script>
@endpush
