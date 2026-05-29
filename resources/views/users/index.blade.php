@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('breadcrumb', 'Pengaturan › User')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar User</span>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            
        </a>
    </div>

    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="search-bar" style="margin-bottom:20px">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama atau email..."
                    value="{{ request('search') }}">
            </div>
            <select name="role" class="form-control" style="min-width:140px">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
            <select name="status" class="form-control" style="min-width:140px">
                <option value="">Semua Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['search', 'role', 'status']))
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">
                        {{ $users->firstItem() + $loop->index }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:36px;height:36px;border-radius:50%;background:{{ $user->role === 'admin' ? 'var(--primary)' : '#64748b' }};display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:white;flex-shrink:0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:500">
                                    {{ $user->name }}
                                    @if($user->id === Auth::id())
                                        <span style="font-size:11px;background:#eff6ff;color:var(--primary);padding:2px 7px;border-radius:10px;margin-left:4px">Anda</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted)">{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-info">
                                <i class="fas fa-shield-alt" style="font-size:10px"></i> Administrator
                            </span>
                        @else
                            <span class="badge badge-secondary">
                                <i class="fas fa-user" style="font-size:10px"></i> Staff
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td style="font-size:13px;color:var(--text-muted)">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('users.show', $user) }}"
                               class="btn btn-secondary btn-sm btn-icon" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $user) }}"
                               class="btn btn-warning btn-sm btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id !== Auth::id())
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus user {{ $user->name }}?')">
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
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-users-cog"></i>
                            <p>Belum ada user. <a href="{{ route('users.create') }}">Tambah user pertama</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
