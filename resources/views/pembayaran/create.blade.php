@extends('layouts.app')

@section('title', 'Tambah Pembayaran - Kos Management')

@section('content')
<div class="card" style="max-width: 640px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main);">Tambah Pembayaran</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Catat transaksi pembayaran baru.</p>
        </div>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul style="margin: 0; padding-left: 16px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="id_sewa">ID Transaksi Sewa <span style="color: red;">*</span></label>
            <select name="id_sewa" id="id_sewa" class="form-control" required>
                <option value="">-- Pilih ID Sewa --</option>
                @foreach($sewaOptions as $sewa)
                    <option value="{{ $sewa->id_sewa }}" {{ old('id_sewa') == $sewa->id_sewa ? 'selected' : '' }}>
                        #{{ $sewa->id_sewa }} – {{ $sewa->penyewa->nama ?? '-' }} (Kamar {{ $sewa->kamar->nomor_kamar ?? '-' }})
                    </option>
                @endforeach
            </select>
            @error('id_sewa') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_bayar">Tanggal Bayar <span style="color: red;">*</span></label>
            <input type="date" name="tanggal_bayar" id="tanggal_bayar"
                   class="form-control" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
            @error('tanggal_bayar') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="nominal">Nominal (Rp) <span style="color: red;">*</span></label>
            <input type="number" name="nominal" id="nominal"
                   class="form-control" value="{{ old('nominal') }}"
                   placeholder="Contoh: 750000" min="0" step="1000" required>
            @error('nominal') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="metode">Metode Pembayaran <span style="color: red;">*</span></label>
            <select name="metode" id="metode" class="form-control" required>
                <option value="">-- Pilih Metode --</option>
                <option value="Cash" {{ old('metode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Transfer" {{ old('metode') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
            @error('metode') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="bukti_pembayaran">Bukti Pembayaran (Opsional)</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                   class="form-control" accept="image/jpeg,image/png,image/jpg">
            <small style="color: var(--text-muted);">Format: JPG, PNG. Maks. 2 MB.</small>
            @error('bukti_pembayaran') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Pembayaran
            </button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
