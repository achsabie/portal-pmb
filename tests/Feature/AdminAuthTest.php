<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible_for_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Admin PMB')
            ->assertSee('Masuk ke Dashboard');
    }

    public function test_admin_can_login_and_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');

        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_login_from_admin_pages(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/admission-paths')->assertRedirect('/login');
    }

    public function test_dashboard_shows_summary_counts(): void
    {
        $admin = User::factory()->admin()->create();

        $path = AdmissionPath::factory()->create();
        AdmissionPath::factory()->create();
        $program = StudyProgram::factory()->create();

        Inquiry::factory()->count(4)->create([
            'admission_path_id' => $path->id,
            'study_program_id' => $program->id,
            'status' => Inquiry::STATUS_NEW,
        ]);
        Inquiry::factory()->create([
            'admission_path_id' => $path->id,
            'study_program_id' => $program->id,
            'status' => Inquiry::STATUS_CONTACTED,
        ]);
        News::factory()->count(3)->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Jalur Seleksi')
            ->assertSee('Peminat Baru')
            ->assertSee('Total Berita')
            ->assertSee(route('admin.admission-paths.index'))
            ->assertViewHas('totalPaths', 2)
            ->assertViewHas('newInquiries', 4)
            ->assertViewHas('totalNews', 3);
    }

    public function test_editor_can_open_dashboard_but_gets_forbidden_on_admission_paths(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.admission-paths.index'));

        $this->actingAs($editor)
            ->get(route('admin.admission-paths.index'))
            ->assertForbidden();
    }
}
