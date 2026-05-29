@extends('layouts.app')

@section('title', 'Daftar Anggota')
@section('page-title', 'Daftar Anggota')
@section('breadcrumb', 'Sirkulasi › Anggota')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Data Anggota</span>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah Anggota
        </a>
        @endif
    </div>
    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="search-bar" style="margin-bottom:20px">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama, email, kode anggota..."
                    value="{{ request('search') }}">
            </div>
            <select name="status" class="form-control" style="min-width:140px">
                <option value="">Semua Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Anggota</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Bergabung</th>
                    <th>Status</th>
                    <th>Pinjaman Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td>
                        <span style="font-family:monospace;font-size:12px;background:#f1f5f9;padding:3px 8px;border-radius:4px">
                            {{ $member->member_code }}
                        </span>
                    </td>
                    <td style="font-weight:500">{{ $member->name }}</td>
                    <td style="font-size:13px;color:var(--text-muted)">{{ $member->email }}</td>
                    <td style="font-size:13px">{{ $member->phone ?? '-' }}</td>
                    <td style="font-size:13px">{{ $member->joined_at->format('d M Y') }}</td>
                    <td>
                        @if($member->status === 'active')
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        @php $active = $member->activeLoans()->count() @endphp
                        @if($active > 0)
                            <span class="badge badge-warning">{{ $active }} buku</span>
                        @else
                            <span style="font-size:13px;color:var(--text-muted)">-</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('members.show', $member) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('members.destroy', $member) }}"
                                onsubmit="return confirm('Hapus anggota ini?')">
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
                            <i class="fas fa-users"></i>
                            <p>Belum ada anggota. @if(Auth::user()->role === 'admin')<a href="{{ route('members.create') }}">Tambah anggota pertama</a>@endif</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($members->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        {{ $members->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
