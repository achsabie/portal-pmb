<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_paginated_inquiries_and_filter_by_path_and_status(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $pathA = AdmissionPath::factory()->create(['name' => 'Jalur A']);
        $pathB = AdmissionPath::factory()->create(['name' => 'Jalur B']);

        Inquiry::factory()->count(11)->create([
            'admission_path_id' => $pathA->id,
            'study_program_id' => $program->id,
            'status' => Inquiry::STATUS_NEW,
        ]);
        $contacted = Inquiry::factory()->create([
            'admission_path_id' => $pathB->id,
            'study_program_id' => $program->id,
            'name' => 'Peminat Jalur B',
            'status' => Inquiry::STATUS_CONTACTED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('Kelola Peminat')
            ->assertSee('Berikutnya')
            ->assertViewHas('inquiries', fn ($inquiries) => $inquiries->total() === 12 && $inquiries->perPage() === 10);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('inquiries', fn ($inquiries) => $inquiries->currentPage() === 2);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['admission_path_id' => $pathB->id]))
            ->assertOk()
            ->assertSee('Peminat Jalur B')
            ->assertViewHas('inquiries', fn ($inquiries) => $inquiries->total() === 1);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['status' => Inquiry::STATUS_CONTACTED]))
            ->assertOk()
            ->assertSee('Peminat Jalur B')
            ->assertViewHas('inquiries', fn ($inquiries) => $inquiries->total() === 1 && $inquiries->first()->id === $contacted->id);
    }

    public function test_admin_can_view_inquiry_detail_and_update_status(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create(['name' => 'Jalur Beasiswa']);
        $program = StudyProgram::factory()->create(['name' => 'Teknik Informatika', 'degree' => 'D4']);
        $inquiry = Inquiry::factory()->create([
            'admission_path_id' => $path->id,
            'study_program_id' => $program->id,
            'name' => 'Nadia Putri Pratama',
            'email' => 'nadia@example.test',
            'phone' => '0812-3456-7890',
            'school' => 'SMKN 1 Kota Nusantara',
            'message' => 'Ingin bertanya tentang kuota.',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('Detail Peminat')
            ->assertSee('Nadia Putri Pratama')
            ->assertSee('nadia@example.test')
            ->assertSee('0812-3456-7890')
            ->assertSee('SMKN 1 Kota Nusantara')
            ->assertSee('Jalur Beasiswa')
            ->assertSee('Teknik Informatika')
            ->assertSee('Ingin bertanya tentang kuota.')
            ->assertSee('Ubah Status')
            ->assertSee('Hapus Peminat');

        $this->actingAs($admin)
            ->patch(route('admin.inquiries.update', $inquiry), [
                'status' => Inquiry::STATUS_CONTACTED,
            ])
            ->assertRedirect(route('admin.inquiries.show', $inquiry))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => Inquiry::STATUS_CONTACTED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.inquiries.update', $inquiry), [
                'status' => Inquiry::STATUS_DONE,
            ])
            ->assertRedirect(route('admin.inquiries.show', $inquiry));

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => Inquiry::STATUS_DONE,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.inquiries.show', $inquiry))
            ->patch(route('admin.inquiries.update', $inquiry), [
                'status' => 'tidak-valid',
            ])
            ->assertRedirect(route('admin.inquiries.show', $inquiry))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => Inquiry::STATUS_DONE,
        ]);
    }

    public function test_admin_can_delete_inquiry(): void
    {
        $admin = User::factory()->admin()->create();
        $inquiry = Inquiry::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_editor_gets_forbidden_on_all_admin_inquiry_routes(): void
    {
        $editor = User::factory()->editor()->create();
        $inquiry = Inquiry::factory()->create(['status' => Inquiry::STATUS_NEW]);

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.inquiries.index'));

        $this->actingAs($editor);
        $this->get(route('admin.inquiries.index'))->assertForbidden();
        $this->get(route('admin.inquiries.show', $inquiry))->assertForbidden();
        $this->patch(route('admin.inquiries.update', $inquiry), ['status' => Inquiry::STATUS_DONE])->assertForbidden();
        $this->delete(route('admin.inquiries.destroy', $inquiry))->assertForbidden();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => Inquiry::STATUS_NEW,
        ]);
    }

    public function test_guests_are_redirected_to_login_from_admin_inquiry_routes(): void
    {
        $inquiry = Inquiry::factory()->create();

        $this->get(route('admin.inquiries.index'))->assertRedirect('/login');
        $this->get(route('admin.inquiries.show', $inquiry))->assertRedirect('/login');
    }
}
