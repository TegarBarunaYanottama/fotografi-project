<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami — UKM Fotografi Alfa Prima</title>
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

        /* Contact Section */
        .contact-section {
            padding: 50px 0; /* Diperkecil dari 80px agar lebih rapat */
            background: var(--secondary);
        }

        .contact-content {
            display: flex;
            gap: 50px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .contact-image {
            flex: 1;
            min-width: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .contact-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .contact-icon {
            color: var(--accent);
            font-size: 1.2rem;
            margin-top: 5px;
        }

        .contact-text a {
            color: var(--light);
            text-decoration: underline;
            transition: color 0.2s;
        }

        .contact-text a:hover {
            color: var(--accent);
        }

        .contact-title {
            font-size: 1.2rem;
            margin-bottom: 5px;
            color: var(--accent);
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

            .contact-content {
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

            .contact-section {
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
                <a href="{{ route('contact') }}" class="active">Contact</a>
            </div>
            <a href="#" class="join-btn">Join Discord</a>
        </div>
    </nav>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="section-desc">
                Memiliki pertanyaan tentang kegiatan kami atau ingin bergabung? Hubungi kami hari ini!
            </p>

            <div class="contact-content">
                <div class="contact-image">
                    <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Kontak UKM">
                </div>
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-icon">🏛️</span>
                        <div>
                            <div class="contact-title">Institusi</div>
                            <div class="contact-text">Kampus Alfa Prima Denpasar</div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div>
                            <div class="contact-title">Lokasi</div>
                            <div class="contact-text">
                                <a href="https://maps.google.com/?q=Kampus+Alfa+Prima,+Jl.+Mahendradatta+No.+123,+Denpasar,+Bali" target="_blank">
                                    Jl. Hayam Wuruk No.186, Sumerta Kelod
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <div>
                            <div class="contact-title">Telepon</div>
                            <div class="contact-text">
                                <a href="tel:+6287777316990">+62 877-7731-6990</a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">✉️</span>
                        <div>
                            <div class="contact-title">Email</div>
                            <div class="contact-text">
                                <a href="mailto:avafotografi781@gmail.com">avafotografi781@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📱</span>
                        <div>
                            <div class="contact-title">TikTok</div>
                            <div class="contact-text">
                                <a href="https://www.tiktok.com/@ukmfotografialfaprima" target="_blank">@ukmfotografialfaprima</a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📸</span>
                        <div>
                            <div class="contact-title">Instagram</div>
                            <div class="contact-text">
                                <a href="https://www.instagram.com/fotografialfaprima" target="_blank">@fotografialfaprima</a>
                            </div>
                        </div>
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