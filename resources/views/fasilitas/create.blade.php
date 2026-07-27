@extends('layouts.app')

@section('title', 'Tambah Fasilitas - Kos-Kosan')

@section('content')
<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tambah Fasilitas</h2>
        <a href="{{ route('fasilitas.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
    </div>

    <form action="{{ route('fasilitas.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="nama_fasilitas">Nama Fasilitas <span style="color: red;">*</span></label>
            <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-control" value="{{ old('nama_fasilitas') }}" placeholder="Contoh: AC, WiFi, Kasur" required>
            @error('nama_fasilitas') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan Fasilitas</button>
    </form>
</div>
@endsection
