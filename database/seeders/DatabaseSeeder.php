<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // 1. Akun Admin Utama
        \App\Models\User::create([
            'name' => 'Admin Amikom',
            'email' => 'admin@amikom.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Insert Kategori Event
        $category = \App\Models\Category::create([
            'name' => 'Seminar IT',
            'slug' => 'seminar-it',
        ]);

        $category2 = \App\Models\Category::firstOrCreate([
            'name' => 'Entertaiment',
            'slug' => 'entertaiment',
        ]);

        $category3 = \App\Models\Category::firstOrCreate([
            'name' => 'Workshop',
            'slug' => 'workshop',
        ]);

        $category4 = \App\Models\Category::firstOrCreate([
            'name' => 'Talk Show',
            'slug' => 'talk-show',
        ]);

        $category5 = \App\Models\Category::firstOrCreate([
            'name' => 'Training',
            'slug' => 'training',
        ]);

        // 3. Insert Sampel Events
        \App\Models\Event::create([
            'category_id' => $category2->id,
            'title' => 'Jazz Night 2025',
            'description' => 'Nikmati malam yang indah dengan alunan musik jazz yang merdu.',
            'date' => '2026-05-10 19:00:00',
            'location' => 'Amikom Baru',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-1.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'Hackaton - Unleash Your Inner Developer',
            'description' => 'Ayo asah skill coding kamu dan ciptakan solusi inovatif untuk tantangan masa depan!',
            'date' => '2026-05-05 10:00:00',
            'location' => 'Inkubator Amikom',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'Seminar AI - The Future of Technology',
            'description' => 'Jelajahi tren terkini dalam kecerdasan buatan dan 
                            teknologi masa depan bersama para ahli di bidangnya.',
            'date' => '2026-05-15 13:00:00',
            'location' => 'Cinema Unit 6',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/event-3.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'Workshop UI/UX: Membangun Website Minimalis',
            'description' => 'Pelajari langkah praktis merancang antarmuka pengguna yang simpel, 
                            fungsional, dan estetis langsung dari ahlinya.',
            'date' => '2026-06-15 09:00:00',
            'location' => 'Lab Komputer 4',
            'price' => 75000,
            'stock' => 40,
            'poster_path' => 'posters/event-workshop.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category4->id,
            'title' => 'Talk Show: The Future of Tech',
            'description' => 'Bergabunglah dalam diskusi seru tentang masa depan teknologi bersama para pakar industri.',
            'date' => '2026-07-20 14:00:00',
            'location' => 'Auditorium Amikom',
            'price' => 60000,
            'stock' => 80,
            'poster_path' => 'posters/event-talkshow.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category5->id,
            'title' => 'Training: Digital Marketing Mastery',
            'description' => 'Tingkatkan keahlian digital marketing Anda dengan pelatihan intensif dari para ahli.',
            'date' => '2026-08-10 09:00:00',
            'location' => 'Lab Komputer 2',
            'price' => 80000,
            'stock' => 50,
            'poster_path' => 'posters/event-training.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'Workshop: Slicing Desain Figma ke Tailwind CSS',
            'description' => 'Praktik langsung mengubah desain antarmuka menjadi kode website responsif langkah demi langkah 
                            secara simpel dan fungsional.',
            'date' => '2026-06-25 10:00:00',
            'location' => 'Lab Komputer 5',
            'price' => 50000,
            'stock' => 40,
            'poster_path' => 'posters/event-workshop-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category4->id,
            'title' => 'Talk Show: Tips Tembus Part-Time Developer Saat Masih Kuliah',
            'description' => 'Membahas cara menyusun CV, mengatur jadwal kuliah, dan membangun portofolio agar sukses 
                            mendapatkan pekerjaan part-time di bidang IT.',
            'date' => '2026-06-28 15:00:00',
            'location' => 'Cinema Unit 6',
            'price' => 25000,
            'stock' => 100,
            'poster_path' => 'posters/event-talkshow-2.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category5->id,
            'title' => 'Training: Setup Environment & Database Menggunakan Laragon',
            'description' => 'Pelatihan dasar menyiapkan server lokal yang cepat dan stabil untuk memperlancar proses 
                            pengembangan aplikasi web kamu.',
            'date' => '2026-07-05 09:00:00',
            'location' => 'Inkubator Amikom',
            'price' => 100000,
            'stock' => 30,
            'poster_path' => 'posters/event-training-2.png',
        ]);
    }
}
