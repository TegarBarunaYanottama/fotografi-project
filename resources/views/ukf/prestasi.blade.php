<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Kami — UKM Fotografi Alfa Prima</title>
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

        .section-desc {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 30px; /* Dinaikkan dari 50px ke 30px */
            color: var(--light);
            font-size: 1.1rem;
        }

        /* Prestasi Section */
        .prestasi-section {
            padding: 50px 0; /* Diperkecil dari 80px agar tidak terlalu jauh ke bawah */
            background: var(--secondary);
        }

        .prestasi-container {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        /* Piagam Image */
        .piagam-wrapper {
            flex: 0 0 350px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            background: rgba(255,255,255,0.05);
            padding: 20px;
        }

        .piagam-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            display: block;
        }

        .piagam-label {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
            color: var(--light);
            font-weight: 500;
        }

        /* Prestasi List */
        .prestasi-list {
            flex: 1;
            min-width: 300px;
        }

        .prestasi-item {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--accent);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .prestasi-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow);
            background: rgba(255,255,255,0.08);
        }

        .year {
            color: var(--accent);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .prestasi-item h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--accent);
        }

        .prestasi-item p {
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

            .prestasi-container {
                flex-direction: column;
            }

            .piagam-wrapper {
                flex: 0 0 100%;
            }

            .section-title {
                font-size: 2rem;
                margin: 30px 0 15px; /* Lebih rapat di mobile */
            }

            .section-desc {
                margin: 0 auto 20px;
                font-size: 1rem;
            }

            .prestasi-section {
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
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('discord') }}">Discord</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <a href="#" class="join-btn">Join Discord</a>
        </div>
    </nav>

    <!-- Prestasi Section -->
    <section class="prestasi-section">
        <div class="container">
            <h2 class="section-title">Prestasi Kami</h2>
            <p class="section-desc">
                Perjalanan UKM Fotografi Alfa Prima dalam mengukir jejak di berbagai kompetisi dan kegiatan nasional.
            </p>

            <div class="prestasi-container">
                <!-- Piagam Image -->
                <div class="piagam-wrapper">
                    <img src="{{ asset('images/IMG-20251107-WA0062.jpg') }}" alt="Piagam Penghargaan UKM Fotografi" class="piagam-image">
                    <div class="piagam-label">Prestasi Fotografi</div>
                </div>

                <!-- Daftar Prestasi -->
                <div class="prestasi-list">
                    <div class="prestasi-item">
                        <div class="year">2024</div>
                        <h3>Juara 3 Tingkat Nasional – Lomba Pembuatan Film Pendek</h3>
                        <p>Diraih oleh Anggota Aktif dalam tema “Hari Anti Korupsi Sedunia tahun 2024”.</p>
                    </div>
                    <div class="prestasi-item">
                        <div class="year">2023</div>
                        <h3>Penghargaan Fotografer Muda Terbaik – Campus Photo Awards</h3>
                        <p>Karya dokumenter tentang kehidupan mahasiswa keseharian mendapat apresiasi juri.</p>
                    </div>
                    <div class="prestasi-item">
                        <div class="year">2023</div>
                        <h3>Finalis – National Student Photo Contest</h3>
                        <p>Mewakili Bali dalam kompetisi tingkat nasional di Jakarta.</p>
                    </div>
                    <div class="prestasi-item">
                        <div class="year">2022</div>
                        <h3>Juara Harapan 2 – Festival Seni Mahasiswa Daerah</h3>
                        <p>Dengan seri foto bertema “Tradisi yang Terlupakan”.</p>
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