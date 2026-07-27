@extends('layouts.app')

@section('title', 'Catatan Insiden & Komplain - Kos-Kosan')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Catatan Insiden & Komplain</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Laporan masalah, kerusakan, atau komplain dari penyewa kos.</p>
        </div>
        <a href="{{ route('catatan-insiden.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Buat Laporan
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
                    <th>Tanggal</th>
                    <th>Penyewa</th>
                    <th>Kamar</th>
                    <th>Deskripsi Laporan</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($insidens as $i)
                <tr>
                    <td style="white-space: nowrap;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-regular fa-calendar" style="color: var(--text-muted);"></i>
                            <span>{{ \Carbon\Carbon::parse($i->tanggal)->format('d M Y') }}</span>
                        </div>
                    </td>
                    <td><strong style="color: var(--text-main); font-size: 0.95rem;">{{ $i->penyewa->nama ?? 'Tidak Diketahui' }}</strong></td>
                    <td>
                        <span class="badge" style="background: #f1f5f9; color: var(--text-main); border: 1px solid var(--border-color);">
                            Kamar {{ $i->kamar->nomor_kamar ?? '-' }}
                        </span>
                    </td>
                    <td style="max-width: 300px; color: var(--text-main);">{{ $i->deskripsi }}</td>
                    <td>
                        @if($i->status == 'Diproses')
                            <span class="badge badge-warning"><i class="fa-solid fa-spinner fa-spin"></i> Diproses</span>
                        @else
                            <span class="badge badge-success"><i class="fa-solid fa-circle-check"></i> Selesai</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2 justify-content-end">
                            @if($i->status == 'Diproses')
                                <form action="{{ route('catatan-insiden.selesai', $i->id_insiden) }}" method="POST" onsubmit="return confirm('Tandai laporan ini sebagai Selesai?');">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm" style="color: #047857;">
                                        <i class="fa-solid fa-check"></i> Selesaikan
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('catatan-insiden.destroy', $i->id_insiden) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?');">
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
                        <i class="fa-solid fa-clipboard-check" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        Belum ada catatan insiden atau komplain.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
