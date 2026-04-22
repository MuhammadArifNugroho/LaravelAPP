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
    // Admin
    \App\Models\User::create([
        'name' => 'Admin Amikom',
        'email' => 'admin@amikom.ac.id',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    // Kategori (minimal 3)
    $seminar = \App\Models\Category::create([
        'name' => 'Seminar',
        'slug' => 'seminar',
    ]);

    $konser = \App\Models\Category::create([
        'name' => 'Konser',
        'slug' => 'konser',
    ]);

    $workshop = \App\Models\Category::create([
        'name' => 'Workshop',
        'slug' => 'workshop',
    ]);

    // Event (minimal 6)
    \App\Models\Event::create([
        'category_id' => $seminar->id,
        'title' => 'UI/UX Masterclass',
        'description' => 'Belajar desain UI/UX dari dasar.',
        'date' => '2026-06-01 10:00:00',
        'location' => 'Lab Komputer 1',
        'price' => 50000,
        'stock' => 50,
    ]);

    \App\Models\Event::create([
        'category_id' => $seminar->id,
        'title' => 'AI Conference',
        'description' => 'Diskusi tentang AI masa depan.',
        'date' => '2026-06-05 09:00:00',
        'location' => 'Auditorium',
        'price' => 75000,
        'stock' => 100,
    ]);

    \App\Models\Event::create([
        'category_id' => $konser->id,
        'title' => 'Music Fest 2026',
        'description' => 'Festival musik terbesar.',
        'date' => '2026-06-10 19:00:00',
        'location' => 'Lapangan Utama',
        'price' => 100000,
        'stock' => 200,
    ]);

    \App\Models\Event::create([
        'category_id' => $konser->id,
        'title' => 'Jazz Night',
        'description' => 'Malam santai dengan jazz.',
        'date' => '2026-06-12 20:00:00',
        'location' => 'Cafe Kampus',
        'price' => 60000,
        'stock' => 80,
    ]);

    \App\Models\Event::create([
        'category_id' => $workshop->id,
        'title' => 'Laravel Workshop',
        'description' => 'Belajar Laravel dari nol.',
        'date' => '2026-06-15 13:00:00',
        'location' => 'Lab 2',
        'price' => 50000,
        'stock' => 40,
    ]);

    \App\Models\Event::create([
        'category_id' => $workshop->id,
        'title' => 'Mobile App Development',
        'description' => 'Membuat aplikasi Android.',
        'date' => '2026-06-18 10:00:00',
        'location' => 'Lab 3',
        'price' => 70000,
        'stock' => 60,
    ]);
}
}
