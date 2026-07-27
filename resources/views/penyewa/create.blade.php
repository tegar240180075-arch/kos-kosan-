@extends('layouts.app')

@section('title', 'Tambah Penyewa - Kos-Kosan')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tambah Penyewa</h2>
        <a href="{{ route('penyewa.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
    </div>

    <form action="{{ route('penyewa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color: red;">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required>
                @error('nama') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="nik">NIK (16 Digit) <span style="color: red;">*</span></label>
                <input type="text" name="nik" id="nik" class="form-control" value="{{ old('nik') }}" maxlength="16" required>
                @error('nik') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin <span style="color: red;">*</span></label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
                @error('jenis_kelamin') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="no_hp">No HP</label>
                <input type="text" name="no_hp" id="no_hp" class="form-control" value="{{ old('no_hp') }}">
                @error('no_hp') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="foto_ktp">Foto KTP (Opsional, Max 2MB)</label>
                <input type="file" name="foto_ktp" id="foto_ktp" class="form-control" accept="image/*">
                @error('foto_ktp') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-group mt-3">
            <label for="alamat">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control">{{ old('alamat') }}</textarea>
            @error('alamat') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3" style="width: auto;">Simpan Data Penyewa</button>
    </form>
</div>
@endsection
