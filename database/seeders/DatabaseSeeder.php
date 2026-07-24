<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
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
        User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@potensi-utama.test',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Petugas Kampus',
            'username' => 'petugas',
            'email' => 'petugas@potensi-utama.test',
            'role' => 'user',
        ]);

        Kegiatan::create([
            'judul' => 'Seminar Teknologi Pendidikan',
            'kategori' => 'Seminar',
            'tanggal' => now()->addDays(5)->format('Y-m-d'),
            'lokasi' => 'Auditorium Utama',
            'deskripsi' => 'Seminar mengenai inovasi teknologi dalam pendidikan tinggi dan penerapan digital learning.',
            'gambar' => 'default.jpg',
        ]);

        Kegiatan::create([
            'judul' => 'Workshop Kewirausahaan Mahasiswa',
            'kategori' => 'Workshop',
            'tanggal' => now()->addDays(12)->format('Y-m-d'),
            'lokasi' => 'Laboratorium Bisnis',
            'deskripsi' => 'Workshop interaktif untuk mengembangkan ide bisnis dan rencana usaha bagi mahasiswa.',
            'gambar' => 'default.jpg',
        ]);
    }
}
