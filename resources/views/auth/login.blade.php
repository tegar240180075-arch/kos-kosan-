@extends('layouts.app')

@section('title', 'Login - Kos-Kosan')

@push('styles')
<style>
    .auth-container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        width: 100%;
        background: #0f172a;
        background-image: radial-gradient(at 0% 0%, hsla(215,98%,61%,0.15) 0px, transparent 50%),
                          radial-gradient(at 100% 100%, hsla(217,91%,60%,0.1) 0px, transparent 50%);
        padding: 20px;
    }

    .auth-card {
        background: #ffffff;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 420px;
        border: 1px solid var(--border-color);
    }

    .auth-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: var(--primary);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 28px;
    }
    
    .auth-header h1 {
        font-size: 1.5rem;
        color: var(--text-main);
        margin-bottom: 6px;
        font-weight: 700;
    }
    
    .auth-header p {
        color: var(--text-muted);
        font-size: 0.875rem;
    }
    
    .auth-footer {
        margin-top: 24px;
        text-align: center;
        font-size: 0.875rem;
        color: var(--text-muted);
    }
    
    .auth-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }
    
    .auth-footer a:hover {
        text-decoration: underline;
    }

    .btn-full {
        width: 100%;
        padding: 12px;
        font-size: 0.95rem;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-brand">
            <i class="fa-solid fa-house-user"></i>
            <span>Kos Management</span>
        </div>

        <div class="auth-header">
            <h1>Selamat Datang</h1>
            <p>Silakan login untuk mengakses sistem manajemen kos</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email"><i class="fa-regular fa-envelope" style="margin-right: 6px; color: var(--text-muted);"></i>Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
                @error('email')
                    <span style="color: var(--danger); font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group mb-3">
                <label for="password"><i class="fa-solid fa-lock" style="margin-right: 6px; color: var(--text-muted);"></i>Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-full">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>
        </form>
        

    </div>
</div>
@endsection
