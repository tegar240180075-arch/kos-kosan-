@extends('layouts.app')

@section('title', 'Data Penyewa - Kos-Kosan')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Data Penyewa</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Daftar seluruh penghuni/penyewa kos beserta identitasnya.</p>
        </div>
        <a href="{{ route('penyewa.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus"></i> Tambah Penyewa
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
                    <th>Nama Penyewa</th>
                    <th>Gender</th>
                    <th>No. Telepon / HP</th>
                    <th>Email</th>
                    <th>Status KTP</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penyewas as $p)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-muted); display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                <i class="fa-solid fa-user" style="font-size: 0.85rem;"></i>
                            </div>
                            <div>
                                <strong style="color: var(--text-main); font-size: 0.95rem;">{{ $p->nama }}</strong>
                                <div style="color: var(--text-muted); font-size: 0.775rem;">NIK: {{ $p->nik }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($p->jenis_kelamin == 'L' || strtolower($p->jenis_kelamin) == 'laki-laki')
                            <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;"><i class="fa-solid fa-mars"></i> Laki-laki</span>
                        @else
                            <span class="badge" style="background: #fce7f3; color: #be185d; border: 1px solid #fbcfe8;"><i class="fa-solid fa-venus"></i> Perempuan</span>
                        @endif
                    </td>
                    <td>{{ $p->no_hp ?? '-' }}</td>
                    <td>{{ $p->email ?? '-' }}</td>
                    <td>
                        @if($p->foto_ktp)
                            <span class="badge badge-success"><i class="fa-solid fa-file-check"></i> Ada KTP</span>
                        @else
                            <span class="badge badge-warning"><i class="fa-solid fa-file-excel"></i> Belum ada</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('penyewa.edit', $p->id_penyewa) }}" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('penyewa.destroy', $p->id_penyewa) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus penyewa ini?');">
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
                    <td colspan="6" style="text-align: center; padding: 32px; color: var(--text-muted);">
                        <i class="fa-solid fa-users-slash" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        Belum ada data penyewa yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
