@extends('layouts.app')

@section('title', 'Pengaturan Akun | SembakoKu')
@section('eyebrow', 'Preferensi Admin')
@section('heading', 'Pengaturan Akun')

@push('styles')
<style>
    .profile-wrap {
        max-width: 980px;
        display: grid;
        gap: 20px;
    }

    .profile-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0c1f17 0%, #113626 60%, #065f46 100%);
        color: #ffffff;
        border-radius: var(--radius-lg);
        padding: 24px 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        box-shadow: var(--shadow-md);
        animation: fadeSlideUp .4s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .profile-hero::after {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.24), transparent 70%);
        right: -50px;
        top: -80px;
        pointer-events: none;
        animation: pulseGlow 6s ease-in-out infinite;
    }

    @keyframes pulseGlow {
        0%, 100% { transform: scale(1); opacity: 0.85; }
        50% { transform: scale(1.12); opacity: 1; }
    }

    .profile-identity {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .avatar-ring {
        width: 62px;
        height: 62px;
        border-radius: 16px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        display: grid;
        place-items: center;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25), 0 10px 20px rgba(0, 0, 0, 0.22);
        transition: transform .25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .profile-hero:hover .avatar-ring {
        transform: scale(1.06) rotate(-3deg);
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .card-head-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        transition: transform .22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .card:hover .card-head-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .pw-input-wrap {
        position: relative;
    }
    .pw-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--text-muted);
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        padding: 4px 6px;
        border-radius: 6px;
    }
    .pw-toggle:hover {
        color: var(--text-primary);
        background: var(--bg-subtle);
    }

    .strength-meter {
        margin-top: 8px;
        display: grid;
        gap: 5px;
    }
    .strength-track {
        height: 5px;
        border-radius: 999px;
        background: #e5ebe7;
        overflow: hidden;
    }
    .strength-bar {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        transition: width .3s cubic-bezier(0.16, 1, 0.3, 1), background .3s ease;
    }

    @media (max-width: 760px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="profile-wrap">
        <section class="profile-hero">
            <div class="profile-identity">
                <div class="avatar-ring">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:19px;font-weight:800;letter-spacing:-0.01em;">{{ $user->name }}</div>
                    <div style="font-size:13px;color:#b7d2c4;margin-top:2px;">{{ $user->email }}</div>
                    <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <span class="badge" style="background:rgba(16,185,129,0.2);color:#6ee7b7;border-color:rgba(52,211,153,0.35);">
                            <span class="status-dot"></span> Akun Aktif
                        </span>
                        <span style="font-size:11.5px;color:#98baa8;">
                            Bergabung sejak {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <div style="position:relative;z-index:1;text-align:right;">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#8fb3a2;font-weight:700;">Peran Sistem</div>
                <div style="font-size:14.5px;font-weight:700;margin-top:3px;">Administrator Toko</div>
            </div>
        </section>

        <div class="profile-grid animate-stagger">
            <div class="card">
                <div class="card-header">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="card-head-icon" style="background:#ecfdf5;color:#059669;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title">Informasi Profil</h2>
                            <p class="card-subtitle">Perbarui nama tampilan dan alamat email administrator.</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('profile.update') }}" method="POST" class="card-body">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom:14px;">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div style="margin-bottom:18px;">
                        <label class="form-label" for="email">Email Login</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Perubahan Profil</button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="card-head-icon" style="background:#eff6ff;color:#2563eb;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title">Keamanan &amp; Password</h2>
                            <p class="card-subtitle">Gunakan minimal 8 karakter kombinasi huruf &amp; angka.</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('profile.password') }}" method="POST" class="card-body">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom:14px;">
                        <label class="form-label" for="current_password">Password Saat Ini</label>
                        <div class="pw-input-wrap">
                            <input id="current_password" type="password" name="current_password" class="form-control" style="padding-right:64px;" required>
                            <button type="button" class="pw-toggle" onclick="toggleFieldPw('current_password', this)">Lihat</button>
                        </div>
                        @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div style="margin-bottom:14px;">
                        <label class="form-label" for="password">Password Baru</label>
                        <div class="pw-input-wrap">
                            <input id="password" type="password" name="password" class="form-control" style="padding-right:64px;" oninput="checkPwStrength(this.value)" required>
                            <button type="button" class="pw-toggle" onclick="toggleFieldPw('password', this)">Lihat</button>
                        </div>
                        <div class="strength-meter" id="pwStrengthWrap" style="display:none;">
                            <div class="strength-track">
                                <div class="strength-bar" id="pwStrengthBar"></div>
                            </div>
                            <span id="pwStrengthText" style="font-size:11.5px;font-weight:600;color:var(--text-muted);"></span>
                        </div>
                        @error('password') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div style="margin-bottom:18px;">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="pw-input-wrap">
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" style="padding-right:64px;" required>
                            <button type="button" class="pw-toggle" onclick="toggleFieldPw('password_confirmation', this)">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-secondary" style="width:100%;">Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleFieldPw(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Tutup';
        } else {
            input.type = 'password';
            btn.textContent = 'Lihat';
        }
    }

    function checkPwStrength(val) {
        const wrap = document.getElementById('pwStrengthWrap');
        const bar = document.getElementById('pwStrengthBar');
        const text = document.getElementById('pwStrengthText');

        if (!val) {
            wrap.style.display = 'none';
            return;
        }
        wrap.style.display = 'grid';

        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { width: '25%', color: '#dc2626', label: 'Lemah (minimal 8 karakter)' },
            { width: '50%', color: '#f59e0b', label: 'Cukup' },
            { width: '75%', color: '#0ea5e9', label: 'Kuat' },
            { width: '100%', color: '#059669', label: 'Sangat Kuat' },
        ];
        const lvl = levels[Math.max(0, score - 1)];
        bar.style.width = lvl.width;
        bar.style.background = lvl.color;
        text.textContent = 'Kekuatan password: ' + lvl.label;
        text.style.color = lvl.color;
    }
</script>
@endpush
