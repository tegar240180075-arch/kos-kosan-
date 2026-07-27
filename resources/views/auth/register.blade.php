@extends('layouts.app')

@section('title', 'Register - Kos-Kosan')

@push('styles')
<style>
    .auth-container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        width: 100%;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 20px;
    }

    .auth-card {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 500px;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .auth-header h1 {
        font-size: 1.8rem;
        color: var(--text-main);
        margin-bottom: 10px;
    }
    
    .auth-header p {
        color: var(--text-muted);
        font-size: 0.9rem;
    }
    
    .auth-footer {
        margin-top: 20px;
        text-align: center;
        font-size: 0.9rem;
    }
    
    .auth-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }
    
    .auth-footer a:hover {
        text-decoration: underline;
    }
    
    .row {
        display: flex;
        gap: 15px;
    }
    
    .col {
        flex: 1;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Buat Akun</h1>
            <p>Daftar untuk mengelola kos-kosan Anda</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama" required value="{{ old('nama') }}">
                @error('nama')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="form-group col">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required value="{{ old('email') }}">
                    @error('email')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="no_hp">No HP</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="0812..." value="{{ old('no_hp') }}">
                </div>
            </div>
            
            <input type="hidden" name="role" value="Admin">

            <div class="row mb-3">
                <div class="form-group col">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                    @error('password')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi Password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>
        
        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</div>
@endsection
