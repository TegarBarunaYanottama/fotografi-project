@extends('layouts.app')

@section('title', 'UKM Fotografi Alfa Prima')

@section('content')
<style>
    :root {
        --primary: #0F172A;
        --secondary: #1E293B;
        --accent: #3B82F6;
        --text: #F1F5F9;
        --light: #CBD5E1;
        --shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    /* ✅ Background halaman utama — turun sedikit & tetap di tengah horizontal */
    body {
        background: url('/images/ukmfotografi.jpg') center 40% / cover no-repeat;
        background-attachment: fixed;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Overlay gelap agar seluruh konten tetap terbaca */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.85); /* sesuai --primary */
        z-index: -1;
    }

    .hero {
        padding: 80px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .tagline {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.3);
        border-radius: 30px;
        padding: 8px 20px;
        font-size: 0.9rem;
        margin-bottom: 20px;
        display: inline-block;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        letter-spacing: -1px;
    }

    .hero p {
        max-width: 600px;
        margin: 0 auto 30px;
        font-size: 1.1rem;
        color: var(--light);
    }

    .hero-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .btn {
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--accent);
        color: white;
        border: 2px solid var(--accent);
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: transparent;
        color: var(--accent);
        border: 2px solid var(--accent);
    }

    .btn-secondary:hover {
        background: rgba(59, 130, 246, 0.1);
        transform: translateY(-2px);
    }

    .section-title {
        text-align: center;
        font-size: 2.5rem;
        margin: 80px 0 30px;
        color: var(--accent);
    }

    .section-desc {
        text-align: center;
        max-width: 600px;
        margin: 0 auto 50px;
        color: var(--light);
        font-size: 1.1rem;
    }

    /* ✅ Background transparan agar gambar terlihat di seluruh halaman */
    .activities {
        padding: 50px 0;
        background: transparent;
    }

    .activities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .activity-card {
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .activity-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
        background: rgba(255,255,255,0.08);
    }

    .activity-icon {
        font-size: 3rem;
        color: var(--accent);
        margin-bottom: 20px;
    }

    .activity-card h3 {
        font-size: 1.3rem;
        margin-bottom: 15px;
    }

    .activity-card p {
        color: var(--light);
        font-size: 0.95rem;
    }

    .prestasi {
        padding: 50px 0;
        background: transparent;
    }

    .prestasi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .prestasi-card {
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        padding: 25px;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
        position: relative;
    }

    .prestasi-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
        background: rgba(255,255,255,0.08);
    }

    .medal {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background: #FFD700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #000;
    }

    .prestasi-card h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .date {
        color: var(--accent);
        font-size: 0.9rem;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .prestasi-card p {
        color: var(--light);
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .section-title {
            font-size: 2rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container mx-auto px-4">
        <div class="tagline">🎓 Kampus Alfa Prima Denpasar</div>
        <h1>UKM Fotografi Alfa Prima</h1>
        <p>Komunitas fotografi mahasiswa di bawah naungan Kampus Alfa Prima Denpasar yang berdedikasi untuk mengembangkan bakat dan kreativitas dalam dunia fotografi.</p>
        <div class="hero-buttons">
            <a href="{{ url('/kegiatan') }}" class="btn btn-primary">Lihat Kegiatan</a>
            <a href="#" class="btn btn-secondary">Join Discord</a>
        </div>
    </div>
</section>

<!-- Kegiatan Section -->
<section class="activities" id="kegiatan">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Kegiatan Kami</h2>
        <p class="section-desc">Sebagai komunitas fotografi aktif di Kampus Alfa Prima Denpasar, kami menyelenggarakan berbagai kegiatan menarik yang bertujuan untuk mengembangkan skill dan mempererat silaturahmi antar anggota.</p>

        <div class="activities-grid">
            <div class="activity-card">
                <div class="activity-icon">🚶‍♂️</div>
                <h3>Photo Walk Bulanan</h3>
                <p>Kegiatan rutin bulanan di mana anggota berjalan-jalan sambil berfoto di lokasi menarik sekitar kampus dan kota Denpasar.</p>
            </div>

            <div class="activity-card">
                <div class="activity-icon">👨‍🏫</div>
                <h3>Workshop Fotografi</h3>
                <p>Workshop rutin yang diadakan setiap bulan dengan instruktur profesional untuk meningkatkan teknik fotografi dasar hingga lanjutan.</p>
            </div>

            <div class="activity-card">
                <div class="activity-icon">💻</div>
                <h3>Editing Class</h3>
                <p>Sesi pembelajaran editing foto menggunakan Adobe Lightroom dan Photoshop, cocok untuk pemula maupun yang sudah punya dasar.</p>
            </div>

            <div class="activity-card">
                <div class="activity-icon">👥</div>
                <h3>Sharing Session</h3>
                <p>Forum diskusi mingguan di mana anggota saling berbagi pengalaman, teknik fotografi, dan memberikan feedback terhadap karya-karya yang telah dibuat.</p>
            </div>

            <div class="activity-card">
                <div class="activity-icon">📸</div>
                <h3>Event Coverage</h3>
                <p>Tim UKM Fotografi aktif dalam mendokumentasikan berbagai kegiatan kampus seperti seminar, wisuda, festival seni, dan acara-acara resmi lainnya.</p>
            </div>

            <div class="activity-card">
                <div class="activity-icon">🏆</div>
                <h3>Internal Competition</h3>
                <p>Kompetisi fotograji internal yang diadakan setiap bulan dengan tema berbeda-beda untuk mendorong kreativitas dan kompetisi sehat antar anggota.</p>
            </div>
        </div>
    </div>
</section>

<!-- Prestasi Section -->
<section class="prestasi" id="prestasi">
    <div class="container mx-auto px-4">
        <h2 class="section-title">Prestasi & Kemenangan</h2>
        <p class="section-desc">Sebagai komunitas fotografi aktif, kami telah meraih berbagai prestasi dan mengadakan banyak kegiatan yang membanggakan.</p>

        <div class="prestasi-grid">
            <div class="prestasi-card">
                <div class="medal">🥇</div>
                <h3>Juara 1 Lomba Fotografi Nasional</h3>
                <div class="date">Januari 2024</div>
                <p>Tim UKM Fotografi Alfa Prima berhasil meraih juara pertama dalam Lomba Fotografi Nasional tingkat mahasiswa se-Indonesia.</p>
            </div>

            <div class="prestasi-card">
                <div class="medal">🥈</div>
                <h3>Juara 2 Festival Seni Kampus</h3>
                <div class="date">Maret 2024</div>
                <p>Meraih posisi kedua dalam Festival Seni Kampus se-Bali dengan kategori fotografi, mengalahkan 15 tim dari kampus lain.</p>
            </div>

            <div class="prestasi-card">
                <div class="medal">🏅</div>
                <h3>Best Community Award</h3>
                <div class="date">April 2024</div>
                <p>Diaju sebagai UKM terbaik di Kampus Alfa Prima Denpasar untuk kategori komunitas kreatif dan produktif tahun ini.</p>
            </div>

            <div class="prestasi-card">
                <div class="medal">📖</div>
                <h3>Publikasi di Majalah Fotografi</h3>
                <div class="date">Mei 2024</div>
                <p>Karya-karya anggota UKM Fotografi Alfa Prima dipublikasikan di majalah fotografi nasional "Lens Indonesia" edisi Mei 2024.</p>
            </div>

            <div class="prestasi-card">
                <div class="medal">🎓</div>
                <h3>Representasi Kampus</h3>
                <div class="date">Juni 2024</div>
                <p>Tim UKM mewakili Kampus Alfa Prima Denpasar dalam kompetisi fotografi tingkat nasional di Jakarta dan berhasil masuk 10 besar dari 200 tim peserta.</p>
            </div>

            <div class="prestasi-card">
                <div class="medal">🤝</div>
                <h3>Kolaborasi dengan Brand</h3>
                <div class="date">Juli 2024</div>
                <p>Berhasil menjalin kerjasama dengan brand fashion lokal untuk proyek pemotretan kampanye produk terbaru mereka.</p>
            </div>
        </div>
    </div>
</section>
@endsection