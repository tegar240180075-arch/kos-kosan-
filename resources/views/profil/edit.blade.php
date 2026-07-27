@extends('layouts.app')

@section('title', 'Edit Profil - Kos-Kosan')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">

    {{-- Header --}}
    <div style="margin-bottom: 28px;">
        <h2 style="font-size: 1.4rem; font-weight: 700; color: var(--text-main);">Pengaturan Profil</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 4px;">Kelola informasi akun dan keamanan Anda.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Avatar Card --}}
    <div class="card" style="display: flex; align-items: center; gap: 20px; padding: 24px;">
        <div style="
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--primary-light); color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; font-weight: 700;
            border: 3px solid rgba(59,130,246,0.2);
            flex-shrink: 0;
        ">
            {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
        </div>
        <div>
            <div style="font-weight: 700; font-size: 1.1rem; color: var(--text-main);">{{ Auth::user()->nama }}</div>
            <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 2px;">{{ Auth::user()->email }}</div>
            <span class="badge" style="margin-top: 6px; background: var(--primary-light); color: var(--primary); border: 1px solid rgba(59,130,246,0.2);">
                <i class="fa-solid fa-shield-halved"></i> {{ Auth::user()->role }}
            </span>
        </div>
    </div>

    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Informasi Dasar --}}
        <div class="card">
            <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                <i class="fa-solid fa-user" style="color: var(--primary); margin-right: 8px;"></i>
                Informasi Dasar
            </h3>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control"
                    value="{{ old('nama', $user->nama) }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" class="form-control"
                        style="padding-left: 38px;"
                        value="{{ old('email', $user->email) }}" placeholder="email@example.com" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="no_hp">No. Telepon / HP</label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);">
                        <i class="fa-solid fa-phone"></i>
                    </span>
                    <input type="text" name="no_hp" id="no_hp" class="form-control"
                        style="padding-left: 38px;"
                        value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                </div>
            </div>
        </div>

        {{-- Keamanan / Ubah Password --}}
        <div class="card">
            <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 6px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                <i class="fa-solid fa-lock" style="color: var(--primary); margin-right: 8px;"></i>
                Ubah Password
            </h3>
            <p style="color: var(--text-muted); font-size: 0.82rem; margin-bottom: 20px;">
                Kosongkan kolom ini jika tidak ingin mengubah password.
            </p>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input type="password" name="password" id="password" class="form-control"
                        style="padding-left: 38px; padding-right: 44px;"
                        placeholder="Masukkan password baru (min. 6 karakter)" autocomplete="new-password">
                    <button type="button" onclick="togglePass('password', 'eyePassword')"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted);">
                        <i class="fa-solid fa-eye" id="eyePassword"></i>
                    </button>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        style="padding-left: 38px; padding-right: 44px;"
                        placeholder="Ulangi password baru" autocomplete="new-password">
                    <button type="button" onclick="togglePass('password_confirmation', 'eyeConfirm')"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted);">
                        <i class="fa-solid fa-eye" id="eyeConfirm"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>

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
</script>
@endsection
