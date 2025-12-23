<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang UKM Fotografi Alfa Prima</title>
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
            margin: 40px 0 20px; /* Dinaikkan dari 80px ke 40px */
            color: var(--accent);
        }

        /* About Section */
        .about-section {
            padding: 50px 0; /* Diperkecil dari 80px agar lebih rapat */
            background: var(--secondary);
        }

        .about-content {
            display: flex;
            gap: 50px;
            align-items: center;
            flex-wrap: wrap;
        }

        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
        }

        .about-tagline {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 30px;
            padding: 8px 20px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: inline-block;
        }

        .about-text h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .about-text p {
            margin-bottom: 15px;
            color: var(--light);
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

            .about-content {
                flex-direction: column;
            }

            .section-title {
                font-size: 2rem;
                margin: 30px 0 15px; /* Lebih rapat di mobile */
            }

            .about-section {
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
                <a href="{{ route('kegiatan') }}">Kegiatan</a>
                <a href="{{ route('prestasi') }}">Prestasi</a>
                <a href="{{ route('about') }}" class="active">About</a>
                <a href="{{ route('discord') }}">Discord</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <a href="#" class="join-btn">Join Discord</a>
        </div>
    </nav>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <h2 class="section-title">Tentang UKM Fotografi Alfa Prima</h2>

            <div class="about-content">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Lanskap alam">
                </div>
                <div class="about-text">
                    <div class="about-tagline">🎓 Di Bawah Naungan Kampus Alfa Prima Denpasar</div>
                    <h2>UKM Fotografi Alfa Prima</h2>
                    <p>Didirikan pada tahun 2020, UKM Fotografi Alfa Prima adalah komunitas mahasiswa yang berdedikasi untuk mengembangkan kemampuan fotografi dan memberikan layanan fotografi profesional kepada masyarakat kampus dan umum.</p>
                    <p>Sebagai bagian dari keluarga besar Kampus Alfa Prima Denpasar, kami berkomitmen untuk mengembangkan talenta fotografi mahasiswa dan memberikan kontribusi positif bagi dunia fotografi di Indonesia. Tim kami terdiri dari mahasiswa berbakat yang telah mengikuti berbagai pelatihan dan workshop fotografi.</p>
                    <p>Kami menggunakan peralatan profesional terkini dan teknik editing modern untuk menghasilkan karya yang memukau, sambil tetap menjaga nilai-nilai akademik dan profesionalisme sebagai komunitas mahasiswa.</p>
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