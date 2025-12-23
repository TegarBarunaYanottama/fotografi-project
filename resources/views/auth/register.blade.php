@extends('layouts.app')

@section('title', 'Daftar - UKM Fotografi')

@push('styles')
<style>
    body {
        background-color: #0d0d1a;
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .auth-card {
        background: rgba(26, 26, 46, 0.85);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        max-width: 400px;
        width: 100%;
        margin: auto;
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-label {
        font-size: 0.875rem;
        color: #ccc;
        margin-bottom: 5px;
        display: block;
    }

    .form-control {
        background: #f8f8a0;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px 15px;
        color: #333;
        width: 100%;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: white;
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
        outline: none;
    }

    .btn-register {
        background: linear-gradient(135deg, #6c63ff, #8a63ff);
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: bold;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .btn-register:hover {
        background: linear-gradient(135deg, #5a52e0, #7a52e0);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(108, 99, 255, 0.4);
    }

    .link-text {
        color: #6c63ff;
        text-decoration: none;
        font-size: 0.875rem;
        display: block;
        text-align: center;
        margin-top: 10px;
    }

    .link-text:hover {
        text-decoration: underline;
        color: #5a52e0;
    }

    .footer-text {
        font-size: 0.75rem;
        color: #aaa;
        text-align: center;
        margin-top: 20px;
        line-height: 1.4;
    }
</style>
@endpush

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-6">
            <div class="auth-card">
                <h6 class="text-center mb-3" style="color: #6c63ff; font-weight: 500;">
                    Daftar sebagai Anggota UKM Fotografi
                </h6>

                @if(session('success'))
                    <div class="alert alert-success mb-3">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ url('/register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM (Opsional)</label>
                        <input type="text" name="nim" id="nim" class="form-control">
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-register">Daftar</button>
                    </div>

                    <div class="text-center">
                        <a href="{{ url('/login') }}" class="link-text">
                            Sudah punya akun? Masuk di sini
                        </a>
                    </div>
                </form>

                <div class="footer-text">
                    © 2025 UKM Fotografi Alfa Prima — Menyimpan momen, mengembangkan bakat, membangun komunitas.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection