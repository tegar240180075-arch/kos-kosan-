@extends('layouts.app')

@section('title', 'Tambah Kamar - Kos-Kosan')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tambah Kamar</h2>
        <a href="{{ route('kamar.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
    </div>

    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="nomor_kamar">Nomor Kamar <span style="color: red;">*</span></label>
            <input type="text" name="nomor_kamar" id="nomor_kamar" class="form-control" value="{{ old('nomor_kamar') }}" required>
            @error('nomor_kamar')
                <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="harga">Harga Sewa per Bulan (Rp) <span style="color: red;">*</span></label>
            <input type="number" name="harga" id="harga" class="form-control" value="{{ old('harga') }}" required>
            @error('harga')
                <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="ukuran">Ukuran (Opsional)</label>
            <input type="text" name="ukuran" id="ukuran" class="form-control" placeholder="Contoh: 3x4" value="{{ old('ukuran') }}">
            @error('ukuran')
                <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Kamar <span style="color: red;">*</span></label>
            <select name="status" id="status" class="form-control" required>
                <option value="Kosong" {{ old('status') == 'Kosong' ? 'selected' : '' }}>Kosong</option>
                <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
            </select>
            @error('status')
                <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Fasilitas Kamar (Opsional)</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                @foreach($fasilitas as $f)
                <div>
                    <label style="font-weight: normal; cursor: pointer;">
                        <input type="checkbox" name="fasilitas[]" value="{{ $f->id_fasilitas }}">
                        {{ $f->nama_fasilitas }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan Kamar</button>
    </form>
</div>
@endsection
