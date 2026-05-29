@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User')
@section('breadcrumb', 'Pengaturan › User › Detail')

@section('content')
<div style="max-width:560px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Profil User</span>
            <div style="display:flex;gap:8px">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            {{-- Avatar & nama --}}
            <div style="text-align:center;padding:20px 0 28px">
                <div style="width:80px;height:80px;border-radius:50%;background:{{ $user->role === 'admin' ? 'var(--primary)' : '#64748b' }};display:inline-flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;color:white;margin-bottom:14px">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h2 style="font-size:20px;font-weight:700">
                    {{ $user->name }}
                    @if($user->id === Auth::id())
                        <span style="font-size:12px;background:#eff6ff;color:var(--primary);padding:2px 8px;border-radius:10px;margin-left:6px">Anda</span>
                    @endif
                </h2>
                <p style="color:var(--text-muted);font-size:14px;margin-top:4px">{{ $user->email }}</p>
                <div style="margin-top:10px;display:flex;gap:8px;justify-content:center">
                    @if($user->role === 'admin')
                        <span class="badge badge-info"><i class="fas fa-shield-alt" style="font-size:10px"></i> Administrator</span>
                    @else
                        <span class="badge badge-secondary"><i class="fas fa-user" style="font-size:10px"></i> Staff</span>
                    @endif
                    @if($user->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>
            </div>

            {{-- Info detail --}}
            <div style="border-top:1px solid var(--border)">
                <div style="display:flex;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-calendar-plus" style="width:16px"></i> Dibuat</span>
                    <span style="font-size:13px;font-weight:500">{{ $user->created_at->format('d F Y, H:i') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-edit" style="width:16px"></i> Diperbarui</span>
                    <span style="font-size:13px;font-weight:500">{{ $user->updated_at->format('d F Y, H:i') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:14px 0">
                    <span style="font-size:13px;color:var(--text-muted)"><i class="fas fa-envelope" style="width:16px"></i> Email Terverifikasi</span>
                    <span style="font-size:13px;font-weight:500">
                        @if($user->email_verified_at)
                            <span style="color:var(--success)"><i class="fas fa-check-circle"></i> {{ $user->email_verified_at->format('d M Y') }}</span>
                        @else
                            <span style="color:var(--text-muted)">Belum diverifikasi</span>
                        @endif
                    </span>
                </div>
            </div>

            {{-- Actions --}}
            @if($user->id !== Auth::id())
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);display:flex;gap:10px">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit User
                </a>
                <form method="POST" action="{{ route('users.destroy', $user) }}"
                    onsubmit="return confirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
            @else
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
                <a href="{{ route('profile.password') }}" class="btn btn-warning">
                    <i class="fas fa-key"></i> Ganti Password
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
