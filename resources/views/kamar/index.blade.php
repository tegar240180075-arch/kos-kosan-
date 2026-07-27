@extends('layouts.app')

@section('title', 'Data Kamar - Kos-Kosan')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Data Kamar</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Daftar seluruh kamar kos yang tersedia beserta harganya.</p>
        </div>
        <a href="{{ route('kamar.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Kamar
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Kamar</th>
                    <th>Harga / Bulan</th>
                    <th>Ukuran</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kamars as $kamar)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 32px; height: 32px; border-radius: 6px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                <i class="fa-solid fa-door-closed" style="font-size: 0.85rem;"></i>
                            </div>
                            <strong style="font-size: 0.95rem; color: var(--text-main);">Kamar {{ $kamar->nomor_kamar }}</strong>
                        </div>
                    </td>
                    <td><strong style="color: var(--text-main);">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</strong></td>
                    <td>{{ $kamar->ukuran ?? '-' }}</td>
                    <td>
                        @if($kamar->status == 'Kosong')
                            <span class="badge badge-success"><i class="fa-solid fa-check"></i> Kosong</span>
                        @else
                            <span class="badge badge-warning"><i class="fa-solid fa-user-check"></i> Terisi</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('kamar.edit', $kamar->id_kamar) }}" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('kamar.destroy', $kamar->id_kamar) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 32px; color: var(--text-muted);">
                        <i class="fa-solid fa-inbox" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        Belum ada data kamar yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
