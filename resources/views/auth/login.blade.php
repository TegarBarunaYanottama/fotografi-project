@extends('layouts.app')

@section('title', 'Login - UKM Fotografi')

@section('content')
<style>
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary);
        padding: 20px;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        padding: 30px;
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        border: 1px solid rgba(255,255,255,0.1);
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.6s ease-out forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        text-align: center;
        margin-bottom: 25px;
        color: var(--accent);
        opacity: 0;
        animation: slideIn 0.5s ease-out 0.2s forwards;
    }

    .form-group {
        margin-bottom: 20px;
        opacity: 0;
        transform: translateX(-20px);
        animation: slideInRight 0.5s ease-out forwards;
    }

    .form-group:nth-child(2) { animation-delay: 0.3s; }
    .form-group:nth-child(3) { animation-delay: 0.4s; }

    @keyframes slideIn {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: var(--light);
        font-weight: 500;
    }

    .form-input {
        width: 100%;
        padding: 12px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 8px;
        color: var(--text);
        font-size: 1rem;
        transition: border-color 0.3s, background 0.3s;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--accent);
        background: rgba(59, 130, 246, 0.15);
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: var(--accent);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1rem;
        opacity: 0;
        animation: pulseIn 0.5s ease-out 0.5s forwards;
    }

    .btn-login:hover {
        background: #1d4ed8;
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    @keyframes pulseIn {
        0% { opacity: 0; transform: scale(0.95); }
        100% { opacity: 1; transform: scale(1); }
    }

    .register-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
        opacity: 0;
        animation: fadeIn 0.8s ease-out 0.6s forwards;
    }

    .register-link:hover {
        color: #60a5fa;
        text-decoration: underline;
    }

    @keyframes fadeIn {
        to { opacity: 1; }
    }

    .footer-text {
        text-align: center;
        margin-top: 25px;
        color: var(--light);
        font-size: 0.85rem;
        opacity: 0;
        animation: fadeIn 1s ease-out 0.8s forwards;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 20px;
            margin: 0 10px;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <h2 class="login-header" data-aos="fade-up">Login Anggota UKM Fotografi</h2>

        {{-- ✅ Pesan Sukses (dari register) --}}
        @if(session('success'))
            <div style="background: #16a34a; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan Error (login gagal) --}}
        @if(session('error'))
            <div data-aos="fade-left" data-aos-delay="100"
                style="background: #dc2626; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" data-aos="fade-up" data-aos-delay="200">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-input" required autofocus value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-input" required>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <a href="{{ url('/register') }}" class="register-link">Belum punya akun? Daftar di sini</a>

        <p class="footer-text">
            © {{ date('Y') }} UKM Fotografi Alfa Prima — Menyimpan momen, mengembangkan bakat, membangun komunitas.
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Jika AOS belum di-load di layout utama, aktifkan di sini
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 600,
            easing: 'ease-out',
            once: true
        });
    }
</script>
@endsection