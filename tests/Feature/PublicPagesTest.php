<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_content_and_empty_states(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Politeknik Nusantara')
            ->assertSee('Belum ada pengumuman')
            ->assertSee('Belum ada berita')
            ->assertSee('Belum ada program studi')
            ->assertSee('Belum ada fasilitas');

        SiteSetting::create(['key' => 'sambutan', 'value' => 'Sambutan uji coba.']);
        SiteSetting::create(['key' => 'visi', 'value' => 'Visi uji coba.']);
        SiteSetting::create(['key' => 'misi', 'value' => "Misi pertama.\nMisi kedua."]);
        $program = StudyProgram::factory()->create(['name' => 'Teknik Uji', 'slug' => 'teknik-uji', 'degree' => 'D4']);
        $facility = Facility::factory()->create(['name' => 'Lab Uji', 'slug' => 'lab-uji']);
        $announcement = Announcement::factory()->create(['title' => 'Pengumuman Uji', 'slug' => 'pengumuman-uji']);
        $news = News::factory()->create(['title' => 'Berita Uji', 'slug' => 'berita-uji']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sambutan uji coba.')
            ->assertSee('Visi uji coba.')
            ->assertSee('Misi kedua.')
            ->assertSee($program->name)
            ->assertSee($facility->name)
            ->assertSee($announcement->title)
            ->assertSee($news->title);
    }

    public function test_admission_paths_page_lists_published_paths_and_paginates(): void
    {
        $open = AdmissionPath::factory()->open()->create(['name' => 'Jalur Terbuka', 'slug' => 'jalur-terbuka']);
        $upcoming = AdmissionPath::factory()->upcoming()->create(['name' => 'Jalur Segera', 'slug' => 'jalur-segera']);
        $closed = AdmissionPath::factory()->closed()->create(['name' => 'Jalur Tutup', 'slug' => 'jalur-tutup']);
        $draft = AdmissionPath::factory()->open()->create(['name' => 'Jalur Draf', 'slug' => 'jalur-draf', 'is_published' => false]);

        $this->get('/jalur-seleksi')
            ->assertOk()
            ->assertSee($open->name)
            ->assertSee($upcoming->name)
            ->assertSee($closed->name)
            ->assertDontSee($draft->name)
            ->assertSee('Dibuka')
            ->assertSee('Akan dibuka')
            ->assertSee('Ditutup');

        $this->get('/jalur-seleksi?status=dibuka')
            ->assertOk()
            ->assertSee($open->name)
            ->assertDontSee($upcoming->name)
            ->assertDontSee($closed->name);

        AdmissionPath::factory()->open()->count(10)->create();

        $this->get('/jalur-seleksi?page=2')
            ->assertOk()
            ->assertSee('Berikutnya')
            ->assertSee('Sebelumnya');
    }

    public function test_admission_path_detail_page_and_unpublished_returns_not_found(): void
    {
        $path = AdmissionPath::factory()->open()->create([
            'name' => 'Jalur Detail',
            'slug' => 'jalur-detail',
            'description' => 'Deskripsi jalur detail.',
            'requirements' => "1. Syarat pertama.\n2. Syarat kedua.",
            'quota' => 75,
            'fee' => 150000,
        ]);

        $this->get('/jalur-seleksi/'.$path->slug)
            ->assertOk()
            ->assertSee('Jalur Detail')
            ->assertSee('Deskripsi jalur detail.')
            ->assertSee('Syarat pertama.')
            ->assertSee('Syarat kedua.')
            ->assertSee('75 Kursi')
            ->assertSee('Rp 150.000')
            ->assertSee('Saya Berminat Jalur Ini');

        $draft = AdmissionPath::factory()->open()->create([
            'name' => 'Jalur Draf',
            'slug' => 'jalur-draf-detail',
            'is_published' => false,
        ]);

        $this->get('/jalur-seleksi/'.$draft->slug)->assertNotFound();
    }

    public function test_inquiry_form_only_lists_open_admission_paths(): void
    {
        $open = AdmissionPath::factory()->open()->create(['name' => 'Jalur Dibuka Uji', 'slug' => 'jalur-dibuka-uji']);
        $closed = AdmissionPath::factory()->closed()->create(['name' => 'Jalur Ditutup Uji', 'slug' => 'jalur-ditutup-uji']);
        $upcoming = AdmissionPath::factory()->upcoming()->create(['name' => 'Jalur Akan Uji', 'slug' => 'jalur-akan-uji']);
        $program = StudyProgram::factory()->create(['name' => 'Program Uji', 'slug' => 'program-uji', 'degree' => 'D3']);

        $this->get('/form-minat?jalur='.$open->slug)
            ->assertOk()
            ->assertSee('Formulir Minat Calon Mahasiswa')
            ->assertSee($open->name)
            ->assertSee($program->name)
            ->assertDontSee($closed->name)
            ->assertDontSee($upcoming->name)
            ->assertSee('Saya menyetujui penggunaan data saya');
    }

    public function test_news_and_announcement_pages_list_search_and_show_details(): void
    {
        $news = News::factory()->create([
            'title' => 'Berita Pertama Uji',
            'slug' => 'berita-pertama-uji',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
        ]);
        $announcement = Announcement::factory()->create([
            'title' => 'Pengumuman Pertama Uji',
            'slug' => 'pengumuman-pertama-uji',
            'body' => "Isi pengumuman.",
        ]);
        News::factory()->create(['title' => 'Berita Lain Uji', 'slug' => 'berita-lain-uji']);
        Announcement::factory()->create(['title' => 'Pengumuman Lain Uji', 'slug' => 'pengumuman-lain-uji']);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Pertama Uji')
            ->assertSee('Berita Lain Uji');

        $this->get('/berita?q=Pertama')
            ->assertOk()
            ->assertSee('Berita Pertama Uji')
            ->assertDontSee('Berita Lain Uji');

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee($news->title)
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.');

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Pertama Uji')
            ->assertSee('Pengumuman Lain Uji');

        $this->get('/pengumuman/'.$announcement->slug)
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee('Isi pengumuman.');
    }

    public function test_study_programs_and_facilities_pages_show_data_or_empty_states(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Belum ada program studi');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Belum ada fasilitas');

        $program = StudyProgram::factory()->create(['name' => 'Desain Uji', 'slug' => 'desain-uji', 'degree' => 'D4']);
        $facility = Facility::factory()->create(['name' => 'Perpustakaan Uji', 'slug' => 'perpustakaan-uji']);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee($program->name)
            ->assertSee('D4 Sarjana Terapan');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee($facility->name)
            ->assertSee($facility->description);
    }
}
