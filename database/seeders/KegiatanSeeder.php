<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KegiatanSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now()->toDateTimeString();

        $items = [
            [
                'judul' => 'Seminar Nasional Teknologi Informasi',
                'kategori' => 'Seminar',
                'tanggal' => Carbon::now()->addDays(7)->toDateString(),
                'lokasi' => 'Aula Utama',
                'deskripsi' => 'Seminar tentang perkembangan teknologi informasi dan peluang karir di industri IT.',
                'gambar' => 'seminar_it.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Workshop Desain UI/UX',
                'kategori' => 'Workshop',
                'tanggal' => Carbon::now()->addDays(14)->toDateString(),
                'lokasi' => 'Lab Desain',
                'deskripsi' => 'Workshop praktis merancang antarmuka dan pengalaman pengguna untuk aplikasi web dan mobile.',
                'gambar' => 'workshop_uiux.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Lomba Koding Antar Fakultas',
                'kategori' => 'Lomba',
                'tanggal' => Carbon::now()->addDays(21)->toDateString(),
                'lokasi' => 'Lab Komputer 2',
                'deskripsi' => 'Kompetisi pemrograman tingkat mahasiswa dengan hadiah menarik.',
                'gambar' => 'lomba_koding.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Pelatihan Public Speaking',
                'kategori' => 'Pelatihan',
                'tanggal' => Carbon::now()->addDays(10)->toDateString(),
                'lokasi' => 'Ruang Seminar B',
                'deskripsi' => 'Pelatihan keterampilan berbicara di depan umum untuk meningkatkan kepercayaan diri.',
                'gambar' => 'pelatihan_speaking.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Seminar Kewirausahaan Mahasiswa',
                'kategori' => 'Seminar',
                'tanggal' => Carbon::now()->addDays(30)->toDateString(),
                'lokasi' => 'Aula Lantai 3',
                'deskripsi' => 'Membahas strategi memulai usaha dan akses pendanaan untuk mahasiswa.',
                'gambar' => 'seminar_kewirausahaan.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Workshop Fotografi Mobile',
                'kategori' => 'Workshop',
                'tanggal' => Carbon::now()->addDays(12)->toDateString(),
                'lokasi' => 'Studio Foto',
                'deskripsi' => 'Teknik fotografi menggunakan perangkat mobile dan pengolahan dasar.',
                'gambar' => 'workshop_foto.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Hackathon 48 Jam',
                'kategori' => 'Lomba',
                'tanggal' => Carbon::now()->addDays(40)->toDateString(),
                'lokasi' => 'Gedung Inovasi',
                'deskripsi' => 'Hackathon untuk mahasiswa membangun prototipe solusi digital dalam 48 jam.',
                'gambar' => 'hackathon.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Pelatihan Data Science Dasar',
                'kategori' => 'Pelatihan',
                'tanggal' => Carbon::now()->addDays(18)->toDateString(),
                'lokasi' => 'Lab Statistik',
                'deskripsi' => 'Pengenalan analisis data, Python untuk data, dan visualisasi.',
                'gambar' => 'pelatihan_datascience.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Seminar Kesehatan Mental Mahasiswa',
                'kategori' => 'Seminar',
                'tanggal' => Carbon::now()->addDays(5)->toDateString(),
                'lokasi' => 'Ruang Terbuka Hijau',
                'deskripsi' => 'Diskusi dan seminar tentang kesehatan mental dan dukungan kampus.',
                'gambar' => 'seminar_kesehatan.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Workshop Pengembangan Aplikasi Mobile',
                'kategori' => 'Workshop',
                'tanggal' => Carbon::now()->addDays(25)->toDateString(),
                'lokasi' => 'Lab Mobile',
                'deskripsi' => 'Membangun aplikasi mobile cross-platform untuk prototipe cepat.',
                'gambar' => 'workshop_mobile.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('kegiatan')->insert($items);
    }
}
