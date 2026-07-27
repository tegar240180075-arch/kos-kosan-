@extends('layouts.app')

@section('title', 'Data Fasilitas - Kos-Kosan')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Data Fasilitas</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Daftar fasilitas yang tersedia di kos-kosan.</p>
        </div>
        <a href="{{ route('fasilitas.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Fasilitas
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama Fasilitas</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fasilitas as $f)
                <tr>
                    <td><span class="badge" style="background: #f1f5f9; color: var(--text-muted); border: 1px solid var(--border-color);">#{{ $f->id_fasilitas }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 32px; height: 32px; border-radius: 6px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-layer-group" style="font-size: 0.85rem;"></i>
                            </div>
                            <strong style="font-size: 0.95rem; color: var(--text-main);">{{ $f->nama_fasilitas }}</strong>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('fasilitas.edit', $f->id_fasilitas) }}" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('fasilitas.destroy', $f->id_fasilitas) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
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
                    <td colspan="3" style="text-align: center; padding: 32px; color: var(--text-muted);">
                        <i class="fa-solid fa-inbox" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        Belum ada data fasilitas yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
