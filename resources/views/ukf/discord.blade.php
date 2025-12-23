<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Komunitas Discord — UKM Fotografi Alfa Prima</title>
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

        /* Section Title — DINAIKKAN LAGI */
        .section-title {
            text-align: center;
            font-size: 3rem;
            margin: 30px 0 15px; /* Margin atas dikurangi dr 60px → 30px */
            color: var(--accent);
            font-weight: 700;
        }

        .section-desc {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 30px; /* Margin bawah dikurangi dr 50px → 30px */
            color: var(--light);
            font-size: 1.2rem;
            line-height: 1.6;
        }

        /* Discord Section — DINAIKKAN LAGI */
        .discord-section {
            padding: 50px 0; /* Padding atas/bawah dikurangi dr 80px → 50px */
            background: var(--secondary);
        }

        .discord-content {
            display: flex;
            gap: 60px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: -20px; /* ⬆️ NAIIKIN KONTEN VISUAL JUGA */
        }

        .discord-image {
            flex: 1;
            min-width: 380px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .discord-image:hover {
            transform: scale(1.02);
        }

        .discord-image img {
            width: 100%;
            height: auto;
            display: block;
            min-height: 420px;
            object-fit: contain;
            background: #1E293B;
        }

        .discord-info {
            flex: 1;
            min-width: 350px;
            padding: 30px;
            background: rgba(30, 41, 59, 0.4);
            border-radius: 16px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .discord-info h3 {
            font-size: 1.6rem;
            margin-bottom: 20px;
            color: #5865F2;
        }

        .discord-info p {
            color: var(--light);
            font-size: 1.15rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .discord-benefits ul {
            padding-left: 25px;
            color: var(--light);
            line-height: 2;
            font-size: 1.1rem;
        }

        .discord-benefits li {
            margin-bottom: 10px;
        }

        .discord-cta {
            margin-top: 25px;
        }

        .discord-btn {
            display: inline-block;
            background: #5865F2;
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.15rem;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(94, 107, 230, 0.3);
        }

        .discord-btn:hover {
            background: #4753C2;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(94, 107, 230, 0.4);
        }

        /* Footer */
        footer {
            background: var(--secondary);
            padding: 40px 0;
            text-align: center;
            margin-top: 60px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-text {
            color: var(--light);
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .discord-content {
                flex-direction: column;
                gap: 40px;
                margin-top: -10px; /* Naik sedikit juga di mobile */
            }

            .section-title {
                font-size: 2.4rem;
                margin: 30px 0 10px;
            }

            .section-desc {
                font-size: 1.1rem;
                padding: 0 10px;
                margin-bottom: 25px;
            }

            .discord-section {
                padding: 40px 0;
            }

            .discord-image {
                min-width: 100%;
                max-width: 100%;
            }

            .discord-image img {
                min-height: 300px;
            }

            .discord-info {
                min-width: 100%;
                padding: 25px;
            }

            .discord-info h3 {
                font-size: 1.4rem;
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
                <a href="{{ route('discord') }}" class="active">Discord</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <a href="#" class="join-btn">Join Discord</a>
        </div>
    </nav>

    <!-- Discord Section -->
    <section class="discord-section">
        <div class="container">
            <h1 class="section-title">Join Komunitas Discord Kami</h1>
            <p class="section-desc">
                Bergabunglah dengan komunitas UKM Fotografi Alfa Prima di Discord untuk berdiskusi, berbagi karya, dan dapatkan info terbaru!
            </p>

            <div class="discord-content">
                <div class="discord-image">
                    <img src="{{ asset('images/Screenshot (84).png') }}" alt="Promo Discord UKM Fotografi — Diskusi, berbagi karya, workshop eksklusif">
                </div>
                <div class="discord-info">
                    <h3>Mengapa Bergabung?</h3>
                    <p>Komunitas kami di Discord adalah tempat ideal untuk para pecinta fotografi, baik pemula maupun yang sudah berpengalaman.</p>

                    <div class="discord-benefits">
                        <ul>
                            <li>Obral langsung dengan anggota komunitas</li>
                            <li>Share hasil karya dan dapatkan feedback</li>
                            <li>Informasi kegiatan dan event terbaru</li>
                            <li>Workshop dan mentoring fotografi</li>
                        </ul>
                    </div>

                    <div class="discord-cta">
                        <a href="https://discord.gg/YOUR-INVITE-LINK" target="_blank" class="discord-btn">Join Our Server</a>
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