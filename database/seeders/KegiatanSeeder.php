<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menambahkan beberapa data ke tabel kegiatan
        DB::table('kegiatan')->insert([
            [
                'nama' => 'Workshop Laravel',
                'deskripsi' => 'Pelatihan tentang framework Laravel untuk pengembangan aplikasi web.',
            ],
            [
                'nama' => 'Seminar Teknologi',
                'deskripsi' => 'Seminar mengenai perkembangan teknologi terbaru di dunia IT.',
            ],
            [
                'nama' => 'Bootcamp JavaScript',
                'deskripsi' => 'Bootcamp intensif untuk belajar JavaScript dari dasar hingga mahir.',
            ],
            [
                'nama' => 'Webinar UI/UX Design',
                'deskripsi' => 'Webinar mengenai desain user interface dan pengalaman pengguna.',
            ],
            [
                'nama' => 'Kursus ReactJS',
                'deskripsi' => 'Kursus untuk mempelajari ReactJS dan membangun aplikasi frontend modern.',
            ]
        ]);
    }
}
