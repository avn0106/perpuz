@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('breadcrumb', 'Pengaturan › User › Edit')

@section('content')
<div style="display:grid;grid-template-columns:1.2fr 1fr;gap:24px;align-items:start">

    {{-- Form Edit --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Edit: {{ $user->name }}</span>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email <span style="color:red">*</span></label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Role <span style="color:red">*</span></label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror"
                            {{ $user->id === Auth::id() ? 'disabled' : '' }} required>
                            <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @if($user->id === Auth::id())
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <i class="fas fa-lock"></i> Tidak dapat mengubah role sendiri
                            </div>
                        @endif
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div style="display:flex;align-items:center;gap:10px;margin-top:10px">
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                    {{ $user->id === Auth::id() ? 'disabled' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <span style="font-size:14px" id="statusLabel">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        @if($user->id === Auth::id())
                            <input type="hidden" name="is_active" value="1">
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <i class="fas fa-lock"></i> Tidak dapat menonaktifkan akun sendiri
                            </div>
                        @endif
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Perbarui
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Reset Password --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-key" style="color:var(--warning)"></i> Reset Password</span>
        </div>
        <div class="card-body">
            @if($user->id === Auth::id())
                <div style="text-align:center;padding:20px;color:var(--text-muted)">
                    <i class="fas fa-info-circle" style="font-size:32px;margin-bottom:12px;opacity:.5"></i>
                    <p style="font-size:14px">Untuk mengubah password Anda sendiri, gunakan halaman <a href="{{ route('profile.password') }}" style="color:var(--primary)">Ganti Password</a>.</p>
                </div>
            @else
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px">
                    Reset password untuk user <strong>{{ $user->name }}</strong>.
                </p>
                <form method="POST" action="{{ route('users.reset-password', $user) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Password Baru <span style="color:red">*</span></label>
                        <div style="position:relative">
                            <input type="password" name="password" id="newPass"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Min. 8 karakter" required>
                            <button type="button" onclick="togglePass('newPass','eyeNew')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                                <i class="fas fa-eye" id="eyeNew"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password <span style="color:red">*</span></label>
                        <input type="password" name="password_confirmation"
                            class="form-control" placeholder="Ulangi password baru" required>
                    </div>
                    <button type="submit" class="btn btn-warning"
                        onclick="return confirm('Reset password user ini?')">
                        <i class="fas fa-key"></i> Reset Password
                    </button>
                </form>
            @endif
        </div>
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

const toggle = document.querySelector('input[name="is_active"]:not([type="hidden"])');
const label  = document.getElementById('statusLabel');
if (toggle && label) {
    toggle.addEventListener('change', () => {
        label.textContent = toggle.checked ? 'Aktif' : 'Nonaktif';
    });
}
</script>
@endpush
