@extends('layouts.app')

@section('title', 'Detail Transaksi - Kos-Kosan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Detail Transaksi Sewa</h2>
    <a href="{{ route('transaksi-sewa.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 20px;">
    <!-- Detail Transaksi -->
    <div class="card">
        <h3 style="margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Informasi Sewa</h3>
        
        <p><strong>Status:</strong> 
            @if($transaksi->status == 'Aktif')
                <span class="badge badge-success">Aktif</span>
            @else
                <span class="badge badge-warning">Selesai ({{ \Carbon\Carbon::parse($transaksi->tanggal_keluar)->format('d M Y') }})</span>
            @endif
        </p>
        
        <p class="mt-3"><strong>Penyewa:</strong> {{ $transaksi->penyewa->nama ?? '-' }}</p>
        <p><strong>Kamar:</strong> {{ $transaksi->kamar->nomor_kamar ?? '-' }}</p>
        <p><strong>Tanggal Masuk:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d M Y') }}</p>
        <p><strong>Harga Sewa/Bulan:</strong> Rp {{ number_format($transaksi->harga_sewa, 0, ',', '.') }}</p>

        @if($transaksi->status == 'Aktif')
        <div class="mt-3" style="padding-top: 15px; border-top: 1px solid var(--border-color);">
            <form action="{{ route('transaksi-sewa.selesai', $transaksi->id_sewa) }}" method="POST" onsubmit="return confirm('Yakin ingin menyelesaikan masa sewa ini? Status kamar akan kembali menjadi Kosong.');">
                @csrf
                <button type="submit" class="btn btn-danger" style="width: 100%;">Akhiri Masa Sewa (Checkout)</button>
            </form>
        </div>
        @endif
    </div>

    <!-- Riwayat Pembayaran -->
    <div class="card">
        <h3 style="margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Riwayat Pembayaran</h3>
        
        @if($transaksi->pembayaran->count() > 0)
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->pembayaran as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}</td>
                            <td>Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                            <td>{{ $p->metode }}</td>
                            <td>
                                @if($p->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $p->bukti_pembayaran) }}" target="_blank" style="color: var(--primary);">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('pembayaran.destroy', $p->id_pembayaran) }}" method="POST" onsubmit="return confirm('Hapus riwayat pembayaran ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 3px 8px; font-size: 0.7rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: var(--text-muted); margin-bottom: 20px;">Belum ada riwayat pembayaran.</p>
        @endif

        <!-- Form Tambah Pembayaran -->
        @if($transaksi->status == 'Aktif')
        <div style="background: var(--bg-color); padding: 15px; border-radius: 8px;">
            <h4 style="margin-bottom: 15px;">Catat Pembayaran Baru</h4>
            <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_sewa" value="{{ $transaksi->id_sewa }}">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group mb-3">
                        <label>Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" value="{{ $transaksi->harga_sewa }}" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group mb-3">
                        <label>Metode Pembayaran</label>
                        <select name="metode" class="form-control" required>
                            <option value="Cash">Cash / Tunai</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label>Bukti Pembayaran (Opsional)</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
