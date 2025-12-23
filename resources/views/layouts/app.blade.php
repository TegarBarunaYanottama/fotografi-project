<!DOCTYPE html>
<html lang="en" id="html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UKM Fotografi Alfa Prima')</title>

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Dark/Light Mode CSS -->
    <style>
        :root {
            --bg: #0F172A;
            --text: #F1F5F9;
            --card-bg: rgba(255,255,255,0.05);
            --accent: #3B82F6;
            --shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .light {
            --bg: #ffffff;
            --text: #111827;
            --card-bg: rgba(255,255,255,0.9);
            --accent: #2563eb;
            --shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        body {
            background: var(--bg);
            color: var(--text);
            transition: background 0.5s, color 0.5s;
            line-height: 1.6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        /* Dropdown styling */
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: var(--bg);
            border: 1px solid var(--card-bg);
            border-radius: 0.5rem;
            box-shadow: var(--shadow);
            min-width: 200px;
            z-index: 1000;
            margin-top: 0.5rem;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            display: block;
            padding: 0.5rem 1rem;
            color: var(--text);
            text-decoration: none;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: rgba(255,255,255,0.05);
        }

        .dropdown-divider {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin: 0.25rem 0;
        }

        /* Mobile menu */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--bg);
            z-index: 999;
            padding: 2rem;
            overflow-y: auto;
        }

        .mobile-menu.show {
            display: block;
        }

        .mobile-menu a {
            display: block;
            padding: 0.75rem 1rem;
            color: var(--text);
            border-radius: 0.375rem;
            margin-bottom: 0.5rem;
            text-decoration: none;
        }

        .mobile-menu a:hover {
            background: rgba(255,255,255,0.05);
        }

        .mobile-menu .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Toggle Button -->
    <button id="themeToggle" class="theme-toggle">🌓</button>

    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">

                        <a href="{{ url('/') }}" class="font-bold text-xl text-white">UKM Fotografi</a>
                    </div>
                    <!-- Desktop Menu -->
                    <div class="hidden sm:ml-6 sm:flex sm:items-center">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="{{ url('/kegiatan') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white">Home</a>
                            <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white">Kegiatan</a>
                            <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white">Prestasi</a>
                            <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white">Discord</a>
                            <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white">Contact</a>
                        </div>
                    </div>
                </div>

                <!-- Desktop Auth Dropdown -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center relative" id="authDropdownContainer">
                    @if(Auth::check())
                        <button id="authDropdownButton" class="flex items-center text-gray-300 hover:text-white">
                            👤 {{ Auth::user()->name }}
                        </button>
                        <div class="dropdown-menu" id="authDropdownMenu">
                            <a href="{{ url('/discord') }}" class="dropdown-item">Join Discord</a>
                            <hr class="dropdown-divider">
                            <form action="{{ url('/logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item text-left w-full">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ url('/login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-black bg-indigo-400 hover:bg-indigo-300">
                            Login
                        </a>
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <div class="sm:hidden flex items-center">
                    <button id="mobileMenuButton" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-slate-700 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu">
        <span class="close-btn" id="closeMobileMenu">×</span>
        <div class="nav-menu">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('kegiatan') }}">Kegiatan</a>
                <a href="{{ route('prestasi') }}">Prestasi</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('discord') }}">Discord</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <!-- Mobile Auth Section -->
            @if(Auth::check())
                <div class="pt-4 border-t border-slate-700">
                    <p class="text-sm mb-2">Halo, {{ Auth::user()->name }}</p>
                    <a href="#" class="block px-4 py-2 text-sm">Join Discord</a>
                    <form action="{{ url('/logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ url('/login') }}" class="block mt-4 px-4 py-2 bg-indigo-400 text-black rounded">Login</a>
            @endif
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center">
        <div class="container mx-auto px-4">
            <p class="text-sm">&copy; {{ date('Y') }} UKM Fotografi Alfa Prima — Menyimpan momen, mengembangkan bakat, membangun komunitas.</p>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <!-- Dark/Light Mode & Mobile Menu JS -->
    <script>
        const html = document.documentElement;
        const toggleBtn = document.getElementById('themeToggle');
        const currentTheme = localStorage.getItem('theme') || 'dark';
        html.className = currentTheme;
        toggleBtn.textContent = currentTheme === 'dark' ? '☀️' : '🌙';

        toggleBtn.addEventListener('click', () => {
            const newTheme = html.className === 'dark' ? 'light' : 'dark';
            html.className = newTheme;
            localStorage.setItem('theme', newTheme);
            toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
        });

        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.add('show');
        });

        closeMobileMenu.addEventListener('click', () => {
            mobileMenu.classList.remove('show');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && e.target !== mobileMenuButton) {
                mobileMenu.classList.remove('show');
            }
        });

        // Dropdown for Desktop Auth
        const authDropdownButton = document.getElementById('authDropdownButton');
        const authDropdownMenu = document.getElementById('authDropdownMenu');
        const authDropdownContainer = document.getElementById('authDropdownContainer');

        if (authDropdownButton && authDropdownMenu) {
            authDropdownButton.addEventListener('click', (e) => {
                e.stopPropagation();
                authDropdownMenu.classList.toggle('show');
            });

            document.addEventListener('click', (e) => {
                if (!authDropdownContainer.contains(e.target)) {
                    authDropdownMenu.classList.remove('show');
                }
            });
        }

        // Inisialisasi AOS
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                offset: 100
            });
        });
    </script>

    @stack('scripts')
</body>
</html>