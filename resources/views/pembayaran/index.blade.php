@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Daftar Pembayaran</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Catatan semua transaksi pembayaran sewa.</p>
        </div>
        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Pembayaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ID Sewa</th>
                    <th>Tanggal Bayar</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                    <tr>
                        <td>{{ $p->id_pembayaran }}</td>
                        <td>{{ $p->id_sewa }}</td>
                        <td>{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        <td>{{ $p->metode }}</td>
                        <td>
                            @if($p->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $p->bukti_pembayaran) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $p->bukti_pembayaran) }}" alt="Bukti" style="height: 40px; object-fit: cover; border-radius: 6px;" />
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($p->status === 'Lunas')
                                <span class="badge badge-success">Lunas</span>
                            @elseif($p->status === 'Menunggu')
                                <span class="badge badge-warning">Menunggu</span>
                            @else
                                <span class="badge badge-danger">{{ $p->status }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <form action="{{ route('pembayaran.destroy', $p->id_pembayaran) }}" method="POST" onsubmit="return confirm('Hapus pembayaran ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 32px;">
                            <i class="fa-solid fa-inbox" style="font-size: 2rem; opacity: 0.4; margin-bottom: 8px; display: block;"></i>
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
