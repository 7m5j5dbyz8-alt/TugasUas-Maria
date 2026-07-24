<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'title' => 'Pengumuman Penerimaan Mahasiswa Baru 2026',
                'excerpt' => 'Pendaftaran jalur reguler dan prestasi dibuka mulai 1 Agustus 2026.',
                'body' => 'Universitas Negeri Manado membuka pendaftaran mahasiswa baru untuk tahun akademik 2026/2027. Silakan kunjungi halaman pendaftaran untuk informasi lebih lanjut.',
                'tanggal' => now()->subDays(2)->toDateString(),
                'gambar' => '1784570096_pelatihan.jfif'
            ],
            [
                'title' => 'Workshop Data Science untuk Dosen',
                'excerpt' => 'Workshop intensif selama 3 hari tentang analisis data pendidikan.',
                'body' => 'Workshop ini ditujukan untuk meningkatkan kompetensi dosen dalam pengolahan dan visualisasi data akademik menggunakan Python dan alat open-source.',
                'tanggal' => now()->subDays(10)->toDateString(),
                'gambar' => '1784569689_workshop.jfif'
            ],
            [
                'title' => 'Siap Siaga UNIMA Hadapi Akhir Semester',
                'excerpt' => 'Persiapan ujian akhir dan penyelesaian administrasi akademik telah dimulai.',
                'body' => 'Fakultas dan program studi UNIMA bekerja sama menyediakan layanan bimbingan belajar, konsultasi akademik, dan dukungan administrasi untuk mahasiswa menjelang akhir semester.',
                'tanggal' => now()->subDays(14)->toDateString(),
                'gambar' => '1784570112_debat.jfif'
            ],
            [
                'title' => 'Lomba Karya Tulis Ilmiah Tingkat Provinsi',
                'excerpt' => 'UNIMA mengirimkan tim mahasiswa untuk berkompetisi dalam lomba KTI provinsi.',
                'body' => 'Mahasiswa UNIMA menunjukkan kreativitas risetnya dalam lomba KTI dengan tema inovasi pendidikan dan teknologi. Tim ini didukung oleh dosen pembimbing dari Fakultas Ilmu Pendidikan.',
                'tanggal' => now()->subDays(18)->toDateString(),
                'gambar' => '1784616975_karyatulisilmiah.jfif'
            ],
            [
                'title' => 'Seminar Digital Marketing untuk Mahasiswa',
                'excerpt' => 'Seminar ini membantu mahasiswa memahami strategi branding digital dan pemasaran online.',
                'body' => 'Narasumber profesional berbagi pengalaman digital marketing, termasuk pembuatan konten, pengelolaan media sosial, dan analitik untuk usaha kecil dan komunitas kampus.',
                'tanggal' => now()->subDays(23)->toDateString(),
                'gambar' => '1784634303_seminardigital.jfif'
            ],
            [
                'title' => 'Pelatihan Analisis Data untuk Mahasiswa',
                'excerpt' => 'Sesi praktis penggunaan Excel dan Python untuk analisis data riset.',
                'body' => 'Pelatihan ini membantu mahasiswa memperkuat kemampuan analisis statistik dan presentasi data untuk tugas akhir dan penelitian kampus.',
                'tanggal' => now()->subDays(27)->toDateString(),
                'gambar' => '1784616960_pelatihan.dataanalis.jfif'
            ],
            [
                'title' => 'Penerimaan Proposal Kegiatan Organisasi Mahasiswa',
                'excerpt' => 'Organisasi mahasiswa dapat mengajukan proposal kegiatan hingga akhir bulan ini.',
                'body' => 'Biro Kemahasiswaan menerima proposal kegiatan akademik dan kemahasiswaan. Harap ajukan rencana kegiatan lengkap dengan tujuan, anggaran, dan jadwal pelaksanaan.',
                'tanggal' => now()->subDays(30)->toDateString(),
                'gambar' => '1784570127_publicspeaking.jfif'
            ],
            [
                'title' => 'UNIMA Siapkan Beasiswa Prestasi Akademik',
                'excerpt' => 'Beasiswa prestasi dibuka bagi mahasiswa dengan IPK tinggi dan kontribusi pada kampus.',
                'body' => 'Bagi mahasiswa yang berprestasi akademik dan aktif berkontribusi pada kegiatan kampus, UNIMA menyiapkan beasiswa khusus untuk semester berikutnya.',
                'tanggal' => now()->subDays(35)->toDateString(),
                'gambar' => '1784570112_debat.jfif'
            ],
            [
                'title' => 'Kegiatan Pengabdian Masyarakat oleh UNIMA',
                'excerpt' => 'Tim dosen dan mahasiswa turun ke desa untuk kegiatan edukasi masyarakat.',
                'body' => 'Pengabdian masyarakat ini mencakup pelatihan literasi digital, penyuluhan kesehatan, dan pendampingan UMKM setempat sebagai bentuk kontribusi sosial kampus.',
                'tanggal' => now()->subDays(40)->toDateString(),
                'gambar' => '1784549699_images.jfif'
            ],
            [
                'title' => 'Uji Coba Sistem Informasi Perpustakaan Baru',
                'excerpt' => 'UNIMA sedang menguji coba sistem perpustakaan digital untuk memudahkan peminjaman buku.',
                'body' => 'Sistem informasi perpustakaan baru menghadirkan katalog online, peminjaman buku digital, dan notifikasi otomatis untuk mahasiswa dan dosen.',
                'tanggal' => now()->subDays(45)->toDateString(),
                'gambar' => '1784549817_images (1).jfif'
            ],
            [
                'title' => 'Festival Pendidikan Nasional UNIMA',
                'excerpt' => 'Festival ini menampilkan inovasi pembelajaran dan kreativitas sivitas akademika.',
                'body' => 'Festival Pendidikan Nasional UNIMA menghadirkan pameran riset, lomba presentasi, dan talkshow pendidikan dengan pembicara ahli.',
                'tanggal' => now()->subDays(50)->toDateString(),
                'gambar' => '1784570096_pelatihan.jfif'
            ],
            [
                'title' => 'Pelatihan Bahasa Inggris Intensif',
                'excerpt' => 'Kursus bahasa Inggris intensif untuk persiapan TOEFL dan presentasi internasional.',
                'body' => 'Pelatihan ini menawarkan sesi praktik speaking, listening, dan writing untuk mahasiswa yang ingin memperkuat kompetensi bahasa Inggris akademik.',
                'tanggal' => now()->subDays(55)->toDateString(),
                'gambar' => '1784569689_workshop.jfif'
            ],
            [
                'title' => 'Peluncuran Program Magang Industri',
                'excerpt' => 'Kerja sama baru dengan perusahaan lokal untuk program magang mahasiswa.',
                'body' => 'Program magang industri ini menyediakan tempat bagi mahasiswa untuk menerapkan ilmu di dunia kerja sambil mendapatkan pembimbingan profesional.',
                'tanggal' => now()->subDays(60)->toDateString(),
                'gambar' => '1784616989_uidesign.jfif'
            ],
            [
                'title' => 'Seminar Kewirausahaan Mahasiswa',
                'excerpt' => 'Seminar pengalaman wirausaha dan pembentukan startup kampus.',
                'body' => 'Narasumber dari pelaku usaha berbagi cerita sukses, strategi pemasaran, dan cara mengembangkan usaha kreatif di lingkungan kampus.',
                'tanggal' => now()->subDays(65)->toDateString(),
                'gambar' => '1784634303_seminardigital.jfif'
            ],
            [
                'title' => 'Donor Darah Kemanusiaan UNIMA',
                'excerpt' => 'Aksi donor darah bersama PMI untuk mendukung stok darah lokal.',
                'body' => 'Kegiatan donor darah ini diikuti oleh mahasiswa, dosen, dan staf UNIMA sebagai bentuk kepedulian terhadap kesehatan masyarakat.',
                'tanggal' => now()->subDays(70)->toDateString(),
                'gambar' => '1784569689_workshop.jfif'
            ],
            [
                'title' => 'Pameran Inovasi Pengabdian KKN',
                'excerpt' => 'Mahasiswa KKN memamerkan hasil inovasi program pengabdian masyarakatnya.',
                'body' => 'Pameran ini menampilkan berbagai hasil karya mahasiswa yang mendukung peningkatan kualitas hidup masyarakat desa mitra KKN UNIMA.',
                'tanggal' => now()->subDays(75)->toDateString(),
                'gambar' => '1784616975_karyatulisilmiah.jfif'
            ],
            [
                'title' => 'Sosialisasi Kesehatan Mental Kampus',
                'excerpt' => 'Kegiatan edukasi kesehatan mental untuk mahasiswa dan dosen.',
                'body' => 'Program ini menyediakan sesi sharing, konseling singkat, dan informasi mengenai layanan kesehatan mental di UNIMA.',
                'tanggal' => now()->subDays(80)->toDateString(),
                'gambar' => '1784549817_images (1).jfif'
            ]
        ];

        foreach ($samples as $s) {
            News::updateOrCreate(
                ['slug' => Str::slug($s['title'])],
                array_merge($s, ['slug' => Str::slug($s['title'])])
            );
        }
    }
}
