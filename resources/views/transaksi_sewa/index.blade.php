@extends('layouts.app')

@section('title', 'Transaksi Sewa - Kos-Kosan')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Transaksi Sewa</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Riwayat transaksi dan kontrak penyewaan kamar kos.</p>
        </div>
        <a href="{{ route('transaksi-sewa.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-file-circle-plus"></i> Transaksi Baru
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
                    <th>Tgl Masuk</th>
                    <th>Penyewa</th>
                    <th>No. Kamar</th>
                    <th>Harga Sewa</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-regular fa-calendar-days" style="color: var(--text-muted);"></i>
                            <span>{{ \Carbon\Carbon::parse($t->tanggal_masuk)->format('d M Y') }}</span>
                        </div>
                    </td>
                    <td>
                        <strong style="color: var(--text-main); font-size: 0.95rem;">{{ $t->penyewa->nama ?? 'Tidak Diketahui' }}</strong>
                    </td>
                    <td>
                        <span class="badge" style="background: #f1f5f9; color: var(--text-main); border: 1px solid var(--border-color); font-weight: 600;">
                            Kamar {{ $t->kamar->nomor_kamar ?? '-' }}
                        </span>
                    </td>
                    <td><strong style="color: var(--text-main);">Rp {{ number_format($t->harga_sewa, 0, ',', '.') }}</strong></td>
                    <td>
                        @if($t->status == 'Aktif')
                            <span class="badge badge-success"><i class="fa-solid fa-circle-play"></i> Aktif</span>
                        @else
                            <span class="badge badge-warning"><i class="fa-solid fa-circle-check"></i> Selesai</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('transaksi-sewa.show', $t->id_sewa) }}" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-circle-info"></i> Detail & Pembayaran
                            </a>
                            <form action="{{ route('transaksi-sewa.destroy', $t->id_sewa) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Semua data pembayaran terkait juga akan dihapus.')">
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
                        <i class="fa-solid fa-receipt" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        Belum ada transaksi sewa yang tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
