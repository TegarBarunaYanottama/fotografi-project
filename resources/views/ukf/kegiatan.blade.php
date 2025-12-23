<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kegiatan Kami — UKM Fotografi Alfa Prima</title>
    <style>
        :root {
            --primary: #0F172A;
            --secondary: #1E293B;
            --accent: #3B82F6;
            --text: #F1F5F9;
            --light: #CBD5E1;
            --shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--primary);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navbar */
        nav {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
        }

        .nav-menu a {
            color: var(--light);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: white;
        }

        .join-btn {
            background: var(--accent);
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .join-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        /* Section Title */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin: 40px 0 20px; /* Dinaikkan: dari 80px ke 40px */
            color: var(--accent);
        }

        .section-desc {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 30px; /* Dinaikkan: dari 50px ke 30px */
            color: var(--light);
            font-size: 1.1rem;
        }

        /* Kegiatan Section */
        .kegiatan-section {
            padding: 50px 0; /* Diperkecil dari 80px agar tidak terlalu jauh ke bawah */
            background: var(--secondary);
        }

        .kegiatan-content {
            display: flex;
            gap: 50px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .kegiatan-image {
            flex: 1;
            min-width: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .kegiatan-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .kegiatan-list {
            flex: 1;
            min-width: 300px;
        }

        .kegiatan-item {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--accent);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .kegiatan-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow);
            background: rgba(255,255,255,0.08);
        }

        .kegiatan-item h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--accent);
        }

        .kegiatan-item p {
            color: var(--light);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            background: var(--secondary);
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-text {
            color: var(--light);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .kegiatan-content {
                flex-direction: column;
            }

            .section-title {
                font-size: 2rem;
                margin: 30px 0 15px; /* Lebih rapat di mobile */
            }

            .section-desc {
                margin: 0 auto 20px;
                font-size: 1rem;
            }

            .kegiatan-section {
                padding: 30px 0; /* Lebih ringkas di mobile */
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="container navbar">
            <div class="logo">UKM Fotografi</div>
            <div class="nav-menu">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('kegiatan') }}" class="active">Kegiatan</a>
                <a href="{{ route('prestasi') }}">Prestasi</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('discord') }}">Discord</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <a href="#" class="join-btn">Join Discord</a>
        </div>
    </nav>

    <!-- Kegiatan Section -->
    <section class="kegiatan-section">
        <div class="container">
            <h2 class="section-title">Kegiatan Kami</h2>
            <p class="section-desc">
                Menjelajahi dunia fotografi lewat berbagai kegiatan edukatif, kreatif, dan kolaboratif bersama UKM Fotografi Alfa Prima.
            </p>

            <div class="kegiatan-content">
                <div class="kegiatan-image">
                    <img src="https://images.unsplash.com/photo-1516802273409-68a1a3e8a9c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Kegiatan Fotografi">
                </div>
                <div class="kegiatan-list">
                    <div class="kegiatan-item">
                        <h3>Workshop Fotografi Dasar</h3>
                        <p>Sesi pembelajaran untuk pemula tentang teknik dasar seperti eksposur, komposisi, dan penggunaan kamera.</p>
                    </div>
                    <div class="kegiatan-item">
                        <h3>Hunting Foto Kota Denpasar</h3>
                        <p>Kegiatan outdoor bersama anggota untuk menangkap keindahan arsitektur dan budaya Denpasar.</p>
                    </div>
                    <div class="kegiatan-item">
                        <h3>Event Coverage</h3>
                        <p>Dokumentasi resmi berbagai acara kampus seperti wisuda, seminar, dan festival seni.</p>
                    </div>
                    <div class="kegiatan-item">
                        <h3>Editing & Review Karya</h3>
                        <p>Sesi kritik dan peningkatan karya menggunakan software seperti Lightroom dan Photoshop.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="footer-text">&copy; {{ date('Y') }} UKM Fotografi Alfa Prima — Menyimpan momen, mengembangkan bakat, membangun komunitas.</p>
        </div>
    </footer>
</body>
</html>