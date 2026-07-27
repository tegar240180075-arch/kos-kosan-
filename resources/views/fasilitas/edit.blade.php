@extends('layouts.app')

@section('title', 'Edit Fasilitas - Kos-Kosan')

@section('content')
<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Fasilitas</h2>
        <a href="{{ route('fasilitas.index') }}" class="btn btn-danger" style="width: auto;">Kembali</a>
    </div>

    <form action="{{ route('fasilitas.update', $fasilitas->id_fasilitas) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nama_fasilitas">Nama Fasilitas <span style="color: red;">*</span></label>
            <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-control" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" required>
            @error('nama_fasilitas') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update Fasilitas</button>
    </form>
</div>
@endsection
