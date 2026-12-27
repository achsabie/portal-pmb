<?php

namespace Database\Seeders;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedUsers();
        $this->seedStudyPrograms();
        $this->seedAdmissionPaths();
        $this->seedNews();
        $this->seedAnnouncements();
        $this->seedFacilities();
        $this->seedSiteSettings();
    }

    private function seedUsers(): void
    {
        $password = env('SEED_PASSWORD');

        if (blank($password)) {
            throw new RuntimeException('SEED_PASSWORD harus diatur di .env sebelum menjalankan seeder.');
        }

        $hashedPassword = Hash::make((string) $password);

        User::updateOrCreate(
            ['email' => 'admin@politekniknusantara.test'],
            [
                'name' => 'Admin PMB',
                'password' => $hashedPassword,
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@politekniknusantara.test'],
            [
                'name' => 'Editor PMB',
                'password' => $hashedPassword,
                'role' => User::ROLE_EDITOR,
            ]
        );
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'Teknologi Rekayasa Perangkat Lunak',
                'slug' => 'teknologi-rekayasa-perangkat-lunak',
                'degree' => 'D4',
                'description' => 'Program studi yang mempersiapkan mahasiswa mengembangkan perangkat lunak modern, mulai dari analisis kebutuhan hingga pengujian aplikasi.',
            ],
            [
                'name' => 'Akuntansi',
                'slug' => 'akuntansi',
                'degree' => 'D3',
                'description' => 'Program studi yang membekali mahasiswa dengan kompetensi pencatatan keuangan, perpajakan, dan penyusunan laporan keuangan.',
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'slug' => 'desain-komunikasi-visual',
                'degree' => 'D4',
                'description' => 'Program studi yang mengembangkan kemampuan mahasiswa dalam merancang komunikasi visual untuk media cetak maupun digital.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }
    }

    private function seedAdmissionPaths(): void
    {
        $now = now();

        $paths = [
            [
                'name' => 'Jalur Reguler',
                'slug' => 'jalur-reguler',
                'description' => 'Jalur penerimaan untuk lulusan SMA, SMK, dan MA sederajat melalui seleksi nilai rapor dan tes potensi akademik.',
                'requirements' => "1. Lulusan SMA/SMK/MA sederajat.\n2. Mengunggah rapor semester 1 sampai 5.\n3. Mengikuti tes potensi akademik.",
                'quota' => 120,
                'fee' => 250000,
                'opens_at' => $now->copy()->subDays(10),
                'closes_at' => $now->copy()->addDays(20),
                'is_published' => true,
            ],
            [
                'name' => 'Jalur Prestasi Akademik',
                'slug' => 'jalur-prestasi-akademik',
                'description' => 'Jalur penerimaan bagi calon mahasiswa dengan prestasi akademik menonjol selama menempuh pendidikan menengah.',
                'requirements' => "1. Lulusan SMA/SMK/MA sederajat.\n2. Memiliki nilai rata-rata rapor minimal 85.\n3. Melampirkan piagam prestasi akademik.",
                'quota' => 40,
                'fee' => 150000,
                'opens_at' => $now->copy()->addDays(7),
                'closes_at' => $now->copy()->addDays(30),
                'is_published' => true,
            ],
            [
                'name' => 'Jalur Mandiri',
                'slug' => 'jalur-mandiri',
                'description' => 'Jalur penerimaan yang diselenggarakan secara mandiri oleh Politeknik Nusantara.',
                'requirements' => "1. Lulusan SMA/SMK/MA sederajat.\n2. Mengisi formulir pendaftaran mandiri.\n3. Membayar biaya pendaftaran.",
                'quota' => 80,
                'fee' => 350000,
                'opens_at' => $now->copy()->subDays(60),
                'closes_at' => $now->copy()->subDays(10),
                'is_published' => true,
            ],
            [
                'name' => 'Jalur Beasiswa KIP Kuliah',
                'slug' => 'jalur-beasiswa-kip-kuliah',
                'description' => 'Jalur penerimaan bagi calon mahasiswa pemilik Kartu Indonesia Pintar Kuliah.',
                'requirements' => "1. Lulusan SMA/SMK/MA sederajat.\n2. Memiliki KIP Kuliah aktif.\n3. Melampirkan dokumen pendukung ekonomi.",
                'quota' => 30,
                'fee' => 0,
                'opens_at' => $now->copy()->subDays(5),
                'closes_at' => $now->copy()->addDays(15),
                'is_published' => true,
            ],
        ];

        foreach ($paths as $path) {
            AdmissionPath::updateOrCreate(['slug' => $path['slug']], $path);
        }
    }

    private function seedNews(): void
    {
        $news = [
            [
                'title' => 'Pendaftaran Mahasiswa Baru 2026 Dibuka',
                'slug' => 'pendaftaran-mahasiswa-baru-2026-dibuka',
                'body' => "Politeknik Nusantara resmi membuka pendaftaran mahasiswa baru tahun akademik 2026/2027.\n\nCalon mahasiswa dapat memilih jalur seleksi yang tersedia dan melengkapi seluruh dokumen persyaratan melalui portal ini.",
                'image' => null,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Politeknik Nusantara Gelar Seminar Karier',
                'slug' => 'politeknik-nusantara-gelar-seminar-karier',
                'body' => "Seminar karier menghadirkan praktisi industri untuk berbagi pengalaman tentang dunia kerja dan pengembangan keterampilan.\n\nKegiatan ini terbuka bagi seluruh mahasiswa dan calon mahasiswa.",
                'image' => null,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Kerja Sama Industri untuk Program Magang',
                'slug' => 'kerja-sama-industri-untuk-program-magang',
                'body' => "Politeknik Nusantara menandatangani kerja sama dengan sejumlah perusahaan untuk memperluas kesempatan magang mahasiswa.\n\nKerja sama ini diharapkan meningkatkan kesiapan kerja lulusan.",
                'image' => null,
                'published_at' => now()->subDays(9),
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }

    private function seedAnnouncements(): void
    {
        $announcements = [
            [
                'title' => 'Pengumuman Jadwal Seleksi Tahap Pertama',
                'slug' => 'pengumuman-jadwal-seleksi-tahap-pertama',
                'body' => "Seleksi tahap pertama akan dilaksanakan sesuai jadwal yang tercantum pada masing-masing jalur seleksi.\n\nPeserta wajib memantau portal secara berkala untuk informasi terbaru.",
                'image' => null,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Pembukaan Pendaftaran Jalur Prestasi',
                'slug' => 'pembukaan-pendaftaran-jalur-prestasi',
                'body' => "Pendaftaran Jalur Prestasi Akademik akan segera dibuka.\n\nSiapkan dokumen rapor dan piagam prestasi sebelum periode pendaftaran dimulai.",
                'image' => null,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Perubahan Jam Layanan Admisi',
                'slug' => 'perubahan-jam-layanan-admisi',
                'body' => "Layanan admisi beroperasi pada hari Senin sampai Jumat pukul 08.00-16.00 WIB.\n\nLayanan pada hari Sabtu hanya tersedia melalui kanal daring.",
                'image' => null,
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan',
                'slug' => 'perpustakaan',
                'description' => 'Perpustakaan dengan koleksi buku cetak dan akses sumber belajar digital untuk mendukung kegiatan akademik.',
                'image' => null,
            ],
            [
                'name' => 'Laboratorium Komputer',
                'slug' => 'laboratorium-komputer',
                'description' => 'Laboratorium komputer dengan perangkat modern untuk praktikum pemrograman, desain, dan pengolahan data.',
                'image' => null,
            ],
            [
                'name' => 'Asrama Mahasiswa',
                'slug' => 'asrama-mahasiswa',
                'description' => 'Asrama mahasiswa yang nyaman dan dekat dengan kawasan kampus untuk menunjang kegiatan belajar.',
                'image' => null,
            ],
            [
                'name' => 'Kantin',
                'slug' => 'kantin',
                'description' => 'Kantin kampus yang menyediakan berbagai pilihan makanan dan minuman dengan harga terjangkau.',
                'image' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            'sambutan' => 'Selamat datang di Portal Penerimaan Mahasiswa Baru Politeknik Nusantara. Kami menyediakan informasi jalur seleksi, program studi, dan kegiatan kampus untuk membantu Anda memulai langkah menuju pendidikan tinggi yang berkualitas.',
            'visi' => 'Menjadi politeknik unggul yang menghasilkan lulusan kompeten, berkarakter, dan siap bersaing di tingkat nasional maupun internasional.',
            'misi' => "1. Menyelenggarakan pendidikan vokasi yang berkualitas dan relevan dengan kebutuhan industri.\n2. Mengembangkan penelitian terapan yang bermanfaat bagi masyarakat.\n3. Melaksanakan pengabdian kepada masyarakat secara berkelanjutan.\n4. Membangun kemitraan strategis dengan dunia usaha dan dunia industri.",
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
