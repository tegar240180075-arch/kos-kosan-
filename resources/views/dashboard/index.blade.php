@extends('layouts.app')

@section('title', 'Dashboard - Kos-Kosan')

@push('styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: white;
        padding: 28px 32px;
        border-radius: var(--radius);
        margin-bottom: 28px;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '\f1ad';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 30px;
        bottom: -20px;
        font-size: 140px;
        opacity: 0.05;
        color: white;
        pointer-events: none;
    }

    .welcome-banner h2 {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .welcome-banner p {
        color: #94a3b8;
        font-size: 0.95rem;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        padding: 20px 24px;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    .stat-icon.primary { background: #eff6ff; color: #3b82f6; }
    .stat-icon.success { background: #ecfdf5; color: #10b981; }
    .stat-icon.warning { background: #fffbeb; color: #f59e0b; }

    .stat-info h4 {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .stat-info .stat-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .profile-card {
        background: white;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        padding: 24px;
    }

    .profile-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-main);
    }

    .profile-card h3 i {
        color: var(--primary);
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.925rem;
    }

    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-item .label {
        color: var(--text-muted);
        font-weight: 500;
    }

    .info-item .value {
        font-weight: 600;
        color: var(--text-main);
    }
</style>
@endpush

@section('content')
<div class="welcome-banner">
    <h2>Selamat Datang Kembali, {{ $user->nama }}!</h2>
    <p>Kelola data kos, penyewa, fasilitas, dan transaksi sewa Anda dengan cepat dan efisien.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <div class="stat-info">
            <h4>Role Pengguna</h4>
            <div class="stat-value" style="text-transform: capitalize;">{{ $user->role }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="stat-info">
            <h4>Status Akun</h4>
            <div class="stat-value" style="color: #10b981;">Aktif</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fa-solid fa-phone"></i>
        </div>
        <div class="stat-info">
            <h4>Kontak Utama</h4>
            <div class="stat-value" style="font-size: 1.1rem; padding-top: 4px;">{{ $user->no_hp ?? '-' }}</div>
        </div>
    </div>
</div>

<div class="profile-card">
    <h3><i class="fa-solid fa-id-card"></i> Informasi Profil Akun</h3>
    <div class="info-list">
        <div class="info-item">
            <span class="label">Nama Lengkap</span>
            <span class="value">{{ $user->nama }}</span>
        </div>
        <div class="info-item">
            <span class="label">Alamat Email</span>
            <span class="value">{{ $user->email }}</span>
        </div>
        <div class="info-item">
            <span class="label">No. Telepon / HP</span>
            <span class="value">{{ $user->no_hp ?? '-' }}</span>
        </div>
        <div class="info-item">
            <span class="label">Hak Akses</span>
            <span class="value"><span class="badge badge-success">{{ strtoupper($user->role) }}</span></span>
        </div>
    </div>
</div>

<div class="profile-card" style="margin-top: 28px;">
    <h3><i class="fa-solid fa-file-excel" style="color: #10b981;"></i> Laporan Transaksi Sewa</h3>
    <p style="color: var(--text-muted); margin-bottom: 16px; font-size: 0.95rem;">Unduh laporan semua data transaksi sewa yang dilengkapi dengan informasi tahun untuk memudahkan pengelompokan di Excel.</p>
    <a href="{{ route('export-laporan') }}" class="btn btn-success" style="background-color: #10b981; border-color: #10b981; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 500; font-size: 0.95rem;">
        <i class="fa-solid fa-download"></i> Export Data ke Excel (CSV)
    </a>
</div>
@endsection
