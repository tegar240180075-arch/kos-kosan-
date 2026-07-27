@extends('layouts.app')

@section('title', 'Tambah Transaksi Sewa - Kos-Kosan')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Transaksi Baru</h2>
        <a href="{{ route('transaksi-sewa.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
    </div>

    <form action="{{ route('transaksi-sewa.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="id_penyewa">Pilih Penyewa <span style="color: red;">*</span></label>
            <select name="id_penyewa" id="id_penyewa" class="form-control" required>
                <option value="">-- Pilih Penyewa --</option>
                @foreach($penyewas as $p)
                    <option value="{{ $p->id_penyewa }}" {{ old('id_penyewa') == $p->id_penyewa ? 'selected' : '' }}>
                        {{ $p->nama }} (NIK: {{ substr($p->nik, 0, 6) }}...)
                    </option>
                @endforeach
            </select>
            @error('id_penyewa') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="id_kamar">Pilih Kamar Kosong <span style="color: red;">*</span></label>
            <select name="id_kamar" id="id_kamar" class="form-control" required onchange="setHarga()">
                <option value="" data-harga="">-- Pilih Kamar --</option>
                @foreach($kamars as $k)
                    <option value="{{ $k->id_kamar }}" data-harga="{{ $k->harga }}" {{ old('id_kamar') == $k->id_kamar ? 'selected' : '' }}>
                        Kamar {{ $k->nomor_kamar }} (Rp {{ number_format($k->harga, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            @error('id_kamar') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_masuk">Tanggal Masuk <span style="color: red;">*</span></label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
            @error('tanggal_masuk') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="harga_sewa">Kesepakatan Harga Sewa per Bulan (Rp) <span style="color: red;">*</span></label>
            <input type="number" name="harga_sewa" id="harga_sewa" class="form-control" value="{{ old('harga_sewa') }}" required>
            <small style="color: var(--text-muted);">Secara otomatis terisi sesuai harga kamar, tapi bisa Anda ubah jika ada diskon.</small>
            @error('harga_sewa') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Buat Transaksi Sewa</button>
    </form>
</div>

@push('styles')
<script>
    function setHarga() {
        var select = document.getElementById('id_kamar');
        var harga = select.options[select.selectedIndex].getAttribute('data-harga');
        if(harga) {
            document.getElementById('harga_sewa').value = harga;
        }
    }
</script>
@endpush
@endsection
