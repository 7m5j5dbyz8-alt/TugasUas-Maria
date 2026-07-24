<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'judul' => 'Seminar Digital Marketing UNIMA',
                'kategori' => 'Seminar',
                'tanggal' => now()->subDays(5)->toDateString(),
                'lokasi' => 'Aula Utama UNIMA',
                'deskripsi' => 'Seminar intensif tentang strategi digital marketing untuk mahasiswa dan dosen, dengan studi kasus dunia kampus.',
                'gambar' => 'activities/1784634303_seminardigital.jfif',
            ],
            [
                'judul' => 'Workshop Pelatihan Data Analisis',
                'kategori' => 'Workshop',
                'tanggal' => now()->subDays(9)->toDateString(),
                'lokasi' => 'Laboratorium Komputer UNIMA',
                'deskripsi' => 'Pelatihan dasar analisis data untuk membantu proses penelitian dan pengambilan keputusan akademik.',
                'gambar' => 'activities/1784616960_pelatihandataanalis.jfif',
            ],
            [
                'judul' => 'Lomba Karya Tulis Ilmiah Nasional',
                'kategori' => 'Lomba',
                'tanggal' => now()->subDays(14)->toDateString(),
                'lokasi' => 'Gedung Serbaguna UNIMA',
                'deskripsi' => 'Lomba karya tulis ilmiah antaruniversitas dengan tema inovasi pendidikan dan teknologi.',
                'gambar' => 'activities/1784616975_karyatulisilmiah.jfif',
            ],
            [
                'judul' => 'Pelatihan Public Speaking Mahasiswa',
                'kategori' => 'Pelatihan',
                'tanggal' => now()->subDays(18)->toDateString(),
                'lokasi' => 'Ruang Seminar UNIMA',
                'deskripsi' => 'Pelatihan public speaking untuk meningkatkan kemampuan presentasi dan komunikasi dalam organisasi kampus.',
                'gambar' => 'activities/1784570127_publicspeaking.jfif',
            ],
            [
                'judul' => 'Seminar Karir dan Pengembangan Diri',
                'kategori' => 'Seminar',
                'tanggal' => now()->subDays(22)->toDateString(),
                'lokasi' => 'Aula UNIMA',
                'deskripsi' => 'Seminar karir untuk persiapan lulusan dan pemetaan peluang kerja berbasis kompetensi.',
                'gambar' => 'activities/1784616944_seminar karir.jpg',
            ],
            [
                'judul' => 'Workshop Desain UI/UX untuk Aplikasi Kampus',
                'kategori' => 'Workshop',
                'tanggal' => now()->subDays(26)->toDateString(),
                'lokasi' => 'Studio Desain UNIMA',
                'deskripsi' => 'Workshop praktis merancang antarmuka aplikasi dengan fokus pada pengalaman pengguna dalam konteks pendidikan.',
                'gambar' => 'activities/1784616989_uidesign.jfif',
            ],
            [
                'judul' => 'Debat Mahasiswa Nasional 2026',
                'kategori' => 'Lomba',
                'tanggal' => now()->subDays(30)->toDateString(),
                'lokasi' => 'Gedung Auditorium UNIMA',
                'deskripsi' => 'Debat antar fakultas dengan topik kebijakan pendidikan nasional dan peran generasi muda.',
                'gambar' => 'activities/1784570112_debat.jfif',
            ],
            [
                'judul' => 'Workshop Penguatan Kepemimpinan',
                'kategori' => 'Workshop',
                'tanggal' => now()->subDays(34)->toDateString(),
                'lokasi' => 'Aula Besar UNIMA',
                'deskripsi' => 'Workshop untuk membangun soft skill kepemimpinan serta manajemen organisasi kemahasiswaan.',
                'gambar' => 'activities/1784569689_workshop.jfif',
            ],
            [
                'judul' => 'Seminar Infrastruktur Digital Kampus',
                'kategori' => 'Seminar',
                'tanggal' => now()->subDays(38)->toDateString(),
                'lokasi' => 'Auditorium UNIMA',
                'deskripsi' => 'Pembahasan infrastruktur digital dan sistem informasi terintegrasi untuk Universitas Negeri Manado.',
                'gambar' => 'activities/1784569786_seminar.jpg',
            ],
            [
                'judul' => 'Kunjungan dan Studi Lapangan Aula UPU',
                'kategori' => 'Pelatihan',
                'tanggal' => now()->subDays(42)->toDateString(),
                'lokasi' => 'Aula UPU',
                'deskripsi' => 'Studi lapangan untuk melihat fasilitas aula dan memahami tata kelola ruang seminar di lingkungan kampus.',
                'gambar' => 'activities/1784549546_aula-upu-2.jpg',
            ],
        ];

        foreach ($samples as $sample) {
            Activity::updateOrCreate(
                ['judul' => $sample['judul']],
                $sample
            );
        }
    }
}
