<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitySeeder extends Seeder
{
    public function run()
    {
        Activity::create([
            'title' => 'Photo Walk Bulanan',
            'description' => 'Kegiatan rutin bulanan di mana anggota berjalan-jalan sambil berfoto di lokasi menarik sekitar kampus dan kota Denpasar.',
            'icon' => '🚶‍♂️'
        ]);

        Activity::create([
            'title' => 'Workshop Fotografi',
            'description' => 'Workshop rutin yang diadakan setiap bulan dengan instruktur profesional untuk meningkatkan teknik fotografi dasar hingga lanjutan.',
            'icon' => '👨‍🏫'
        ]);

        Activity::create([
            'title' => 'Editing Class',
            'description' => 'Sesi pembelajaran editing foto menggunakan Adobe Lightroom dan Photoshop, cocok untuk pemula maupun yang sudah punya dasar.',
            'icon' => '💻'
        ]);

        Activity::create([
            'title' => 'Sharing Session',
            'description' => 'Forum diskusi mingguan di mana anggota saling berbagi pengalaman, teknik fotografi, dan memberikan feedback terhadap karya-karya yang telah dibuat.',
            'icon' => '👥'
        ]);

        Activity::create([
            'title' => 'Event Coverage',
            'description' => 'Tim UKM Fotografi aktif dalam mendokumentasikan berbagai kegiatan kampus seperti seminar, wisuda, festival seni, dan acara-acara resmi lainnya.',
            'icon' => '📸'
        ]);

        Activity::create([
            'title' => 'Internal Competition',
            'description' => 'Kompetisi fotografi internal yang diadakan setiap bulan dengan tema berbeda-beda untuk mendorong kreativitas dan kompetisi sehat antar anggota.',
            'icon' => '🏆'
        ]);
    }
}   