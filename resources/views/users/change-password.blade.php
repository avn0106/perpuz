@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page-title', 'Ganti Password')
@section('breadcrumb', 'Profil › Ganti Password')

@section('content')
<div style="max-width:500px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-key" style="color:var(--warning)"></i> Ganti Password</span>
        </div>
        <div class="card-body">

            {{-- Info user --}}
            <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--bg);border-radius:10px;margin-bottom:24px">
                <div style="width:44px;height:44px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:white;flex-shrink:0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight:600">{{ Auth::user()->name }}</div>
                    <div style="font-size:13px;color:var(--text-muted)">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update-password') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Password Saat Ini <span style="color:red">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="current_password" id="currentPass"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="Masukkan password saat ini" required>
                        <button type="button" onclick="togglePass('currentPass','eye1')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                            <i class="fas fa-eye" id="eye1"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="invalid-feedback" style="display:block">{{ $message }}</div>
                    @enderror
                </div>

                <div style="height:1px;background:var(--border);margin:20px 0"></div>

                <div class="form-group">
                    <label class="form-label">Password Baru <span style="color:red">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password" id="newPass"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Min. 8 karakter" required>
                        <button type="button" onclick="togglePass('newPass','eye2')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                            <i class="fas fa-eye" id="eye2"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback" style="display:block">{{ $message }}</div>
                    @enderror
                    {{-- Strength indicator --}}
                    <div id="strengthBar" style="height:4px;border-radius:2px;margin-top:6px;background:#e2e8f0;transition:.3s">
                        <div id="strengthFill" style="height:100%;border-radius:2px;width:0;transition:.3s"></div>
                    </div>
                    <div id="strengthText" style="font-size:11px;margin-top:3px;color:var(--text-muted)"></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru <span style="color:red">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="confPass"
                            class="form-control" placeholder="Ulangi password baru" required>
                        <button type="button" onclick="togglePass('confPass','eye3')"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted)">
                            <i class="fas fa-eye" id="eye3"></i>
                        </button>
                    </div>
                    <div id="matchMsg" style="font-size:12px;margin-top:4px"></div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Password
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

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

// Password strength
const newPass     = document.getElementById('newPass');
const confPass    = document.getElementById('confPass');
const fill        = document.getElementById('strengthFill');
const strengthTxt = document.getElementById('strengthText');
const matchMsg    = document.getElementById('matchMsg');

newPass.addEventListener('input', function () {
    const val = this.value;
    let score = 0;
    if (val.length >= 8)              score++;
    if (/[A-Z]/.test(val))            score++;
    if (/[0-9]/.test(val))            score++;
    if (/[^A-Za-z0-9]/.test(val))     score++;

    const levels = [
        { pct: '0%',   color: '#e2e8f0', label: '' },
        { pct: '25%',  color: '#ef4444', label: 'Sangat Lemah' },
        { pct: '50%',  color: '#f97316', label: 'Lemah' },
        { pct: '75%',  color: '#eab308', label: 'Cukup' },
        { pct: '100%', color: '#22c55e', label: 'Kuat' },
    ];
    fill.style.width      = levels[score].pct;
    fill.style.background = levels[score].color;
    strengthTxt.textContent = levels[score].label;
    strengthTxt.style.color = levels[score].color;
    checkMatch();
});

confPass.addEventListener('input', checkMatch);

function checkMatch() {
    if (!confPass.value) { matchMsg.textContent = ''; return; }
    if (newPass.value === confPass.value) {
        matchMsg.textContent = '✓ Password cocok';
        matchMsg.style.color = 'var(--success)';
    } else {
        matchMsg.textContent = '✗ Password tidak cocok';
        matchMsg.style.color = 'var(--danger)';
    }
}
</script>
@endpush
