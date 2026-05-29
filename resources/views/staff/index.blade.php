@extends('layouts.app')

@section('title', 'Manajemen Petugas')
@section('page-title', 'Manajemen Petugas')
@section('breadcrumb', 'Administrasi › Petugas')

@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;color:#2563eb"><i class="fas fa-user-shield"></i></div>
        <div>
            <div class="stat-value">{{ $totalAdmin }}</div>
            <div class="stat-label">Administrator</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;color:#16a34a"><i class="fas fa-user-tie"></i></div>
        <div>
            <div class="stat-value">{{ $totalStaff }}</div>
            <div class="stat-label">Staff</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fefce8;color:#ca8a04"><i class="fas fa-circle-check"></i></div>
        <div>
            <div class="stat-value">{{ $totalAktif }}</div>
            <div class="stat-label">Akun Aktif</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">

    {{-- ── Tabel Petugas ── --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Petugas</span>
            <span class="badge badge-info">{{ $staff->total() }} petugas</span>
        </div>

        {{-- Filter --}}
        <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
            <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
                <div style="position:relative;flex:1;min-width:200px">
                    <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
                    <input type="text" name="search" class="form-control" style="padding-left:32px"
                        placeholder="Cari nama atau email..." value="{{ request('search') }}">
                </div>
                <select name="role" class="form-control" style="min-width:130px">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="staff" {{ request('role')==='staff' ? 'selected' : '' }}>Staff</option>
                </select>
                <select name="status" class="form-control" style="min-width:130px">
                    <option value="">Semua Status</option>
                    <option value="active"   {{ request('status')==='active'   ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status')==='inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request()->hasAny(['search','role','status']))
                    <a href="{{ route('staff.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Petugas</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $user)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:38px;height:38px;border-radius:50%;
                                    background:{{ $user->role==='admin' ? 'linear-gradient(135deg,#1e40af,#3b82f6)' : 'linear-gradient(135deg,#166534,#16a34a)' }};
                                    display:flex;align-items:center;justify-content:center;
                                    font-size:15px;font-weight:700;color:white;flex-shrink:0">
                                    {{ strtoupper(substr($user->name,0,1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:14px">
                                        {{ $user->name }}
                                        @if($user->id === Auth::id())
                                            <span style="font-size:11px;background:#eff6ff;color:#2563eb;padding:1px 7px;border-radius:10px;margin-left:4px">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-info"><i class="fas fa-shield-alt" style="font-size:10px"></i> Admin</span>
                            @else
                                <span class="badge badge-success"><i class="fas fa-user-tie" style="font-size:10px"></i> Staff</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap">
                                {{-- Edit --}}
                                <button type="button"
                                    onclick="openEdit({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->is_active ? 'true' : 'false' }}, {{ $user->id === Auth::id() ? 'true' : 'false' }})"
                                    class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>

                                {{-- Toggle Status --}}
                                @if($user->id !== Auth::id())
                                <form method="POST" action="{{ route('staff.toggle-status', $user) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon"
                                        style="background:{{ $user->is_active ? '#fef2f2' : '#f0fdf4' }};color:{{ $user->is_active ? 'var(--danger)' : 'var(--success)' }};border:1px solid {{ $user->is_active ? '#fecaca' : '#bbf7d0' }}"
                                        title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                        onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                                        <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                    </button>
                                </form>

                                {{-- Reset Password --}}
                                <button type="button"
                                    onclick="openResetPass({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                    class="btn btn-secondary btn-sm btn-icon" title="Reset Password">
                                    <i class="fas fa-key"></i>
                                </button>

                                {{-- Hapus --}}
                                <form method="POST" action="{{ route('staff.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus petugas {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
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
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-users-cog"></i>
                                <p>Belum ada petugas</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($staff->hasPages())
        <div style="padding:14px 20px;border-top:1px solid var(--border)">
            {{ $staff->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

    {{-- ── Sidebar Form ── --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Form Tambah --}}
        <div class="card" id="addForm">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-user-plus" style="color:var(--primary)"></i> Tambah Petugas</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('staff.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Nama petugas" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="email@contoh.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="staff" {{ old('role','staff')==='staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="addPass"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Min. 8 karakter" required>
                            <button type="button" onclick="togglePass('addPass','eyeAdd')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                                <i class="fas fa-eye" id="eyeAdd"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Ulangi password" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px">
                            <input type="checkbox" name="is_active" value="1" checked> Akun langsung aktif
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;margin-top:16px">
                        <i class="fas fa-user-plus"></i> Tambah Petugas
                    </button>
                </form>
            </div>
        </div>

        {{-- Form Edit (hidden) --}}
        <div class="card" id="editForm" style="display:none;border-color:var(--warning)">
            <div class="card-header" style="background:#fffbeb">
                <span class="card-title"><i class="fas fa-edit" style="color:var(--warning)"></i> Edit Petugas</span>
                <button onclick="closeEdit()" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:18px">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body">
                <form method="POST" id="editFormEl" action="">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="form-group" id="editRoleWrap">
                        <label class="form-label">Role *</label>
                        <select name="role" id="editRole" class="form-control" required>
                            <option value="staff">Staff</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group" id="editStatusWrap">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px">
                            <input type="checkbox" name="is_active" id="editActive" value="1"> Akun aktif
                        </label>
                    </div>
                    <div id="selfNote" style="display:none;font-size:12px;color:var(--text-muted);background:var(--bg);padding:8px 12px;border-radius:7px;margin-bottom:12px">
                        <i class="fas fa-lock"></i> Role dan status tidak bisa diubah untuk akun sendiri
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-warning" style="flex:1">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <button type="button" onclick="closeEdit()" class="btn btn-secondary">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Form Reset Password (hidden) --}}
        <div class="card" id="resetPassForm" style="display:none;border-color:#7c3aed">
            <div class="card-header" style="background:#f5f3ff">
                <span class="card-title"><i class="fas fa-key" style="color:#7c3aed"></i> Reset Password</span>
                <button onclick="closeReset()" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:18px">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body">
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">
                    Reset password untuk: <strong id="resetName"></strong>
                </p>
                <form method="POST" id="resetFormEl" action="">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Password Baru *</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="resetPass"
                                class="form-control" placeholder="Min. 8 karakter" required>
                            <button type="button" onclick="togglePass('resetPass','eyeReset')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                                <i class="fas fa-eye" id="eyeReset"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Ulangi password baru" required>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-sm" style="flex:1;background:#7c3aed;color:white">
                            <i class="fas fa-key"></i> Reset
                        </button>
                        <button type="button" onclick="closeReset()" class="btn btn-secondary btn-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
const myId = {{ Auth::id() }};

function openEdit(id, name, email, role, isActive, isSelf) {
    document.getElementById('editFormEl').action = '/staff/' + id;
    document.getElementById('editName').value  = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value  = role;
    document.getElementById('editActive').checked = isActive;

    if (isSelf) {
        document.getElementById('editRoleWrap').style.display   = 'none';
        document.getElementById('editStatusWrap').style.display = 'none';
        document.getElementById('selfNote').style.display       = 'block';
    } else {
        document.getElementById('editRoleWrap').style.display   = 'block';
        document.getElementById('editStatusWrap').style.display = 'block';
        document.getElementById('selfNote').style.display       = 'none';
    }

    document.getElementById('editForm').style.display = 'block';
    document.getElementById('resetPassForm').style.display = 'none';
    document.getElementById('editForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closeEdit() {
    document.getElementById('editForm').style.display = 'none';
}

function openResetPass(id, name) {
    document.getElementById('resetFormEl').action = '/staff/' + id + '/reset-password';
    document.getElementById('resetName').textContent = name;
    document.getElementById('resetPassForm').style.display = 'block';
    document.getElementById('editForm').style.display = 'none';
    document.getElementById('resetPassForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closeReset() {
    document.getElementById('resetPassForm').style.display = 'none';
}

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
</script>
@endpush
