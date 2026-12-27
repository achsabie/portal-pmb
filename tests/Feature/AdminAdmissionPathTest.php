<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAdmissionPathTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jalur Prestasi Unggul',
            'description' => 'Deskripsi jalur prestasi unggul.',
            'requirements' => "1. Lulusan SMA/SMK/MA.\n2. Memiliki nilai rapor minimal 85.",
            'quota' => 50,
            'fee' => 150000,
            'opens_at' => '2027-01-10T08:00',
            'closes_at' => '2027-02-10T16:00',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_admin_can_see_paginated_admission_paths_list(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 1; $i <= 11; $i++) {
            AdmissionPath::factory()->create([
                'name' => 'Jalur Uji '.$i,
                'slug' => 'jalur-uji-'.$i,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index'))
            ->assertOk()
            ->assertSee('Jalur Uji 11')
            ->assertSee('Berikutnya')
            ->assertViewHas('paths', fn ($paths) => $paths->total() === 11 && $paths->perPage() === 10);

        $this->actingAs($admin)
            ->get(route('admin.admission-paths.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Jalur Uji 1')
            ->assertViewHas('paths', fn ($paths) => $paths->currentPage() === 2);
    }

    public function test_admin_can_create_admission_path_with_unique_generated_slug(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.admission-paths.store'), $this->validPayload())
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('admission_paths', [
            'name' => 'Jalur Prestasi Unggul',
            'slug' => 'jalur-prestasi-unggul',
            'quota' => 50,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.admission-paths.store'), $this->validPayload())
            ->assertRedirect(route('admin.admission-paths.index'));

        $this->assertDatabaseHas('admission_paths', [
            'name' => 'Jalur Prestasi Unggul',
            'slug' => 'jalur-prestasi-unggul-2',
        ]);
        $this->assertDatabaseCount('admission_paths', 2);
    }

    public function test_store_validates_quota_and_closes_at_after_opens_at(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.admission-paths.create'))
            ->post(route('admin.admission-paths.store'), $this->validPayload([
                'name' => '',
                'description' => '',
                'requirements' => '',
                'quota' => '12.5',
                'fee' => -100,
                'opens_at' => '2027-02-10 10:00:00',
                'closes_at' => '2027-01-10 10:00:00',
            ]))
            ->assertRedirect(route('admin.admission-paths.create'))
            ->assertSessionHasErrors(['name', 'description', 'requirements', 'quota', 'fee', 'closes_at']);

        $this->actingAs($admin)
            ->from(route('admin.admission-paths.create'))
            ->post(route('admin.admission-paths.store'), $this->validPayload([
                'opens_at' => '2027-01-10 10:00:00',
                'closes_at' => '2027-01-10 10:00:00',
            ]))
            ->assertSessionHasErrors('closes_at');

        $this->assertDatabaseCount('admission_paths', 0);
    }

    public function test_admin_can_update_admission_path_and_slug_is_regenerated_when_name_changes(): void
    {
        $admin = User::factory()->admin()->create();

        $path = AdmissionPath::factory()->create([
            'name' => 'Jalur Lama',
            'slug' => 'jalur-lama',
        ]);
        AdmissionPath::factory()->create([
            'name' => 'Jalur Baru',
            'slug' => 'jalur-baru',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.admission-paths.update', $path), $this->validPayload([
                'name' => 'Jalur Baru',
                'quota' => 80,
                'is_published' => '0',
            ]))
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('admission_paths', [
            'id' => $path->id,
            'name' => 'Jalur Baru',
            'slug' => 'jalur-baru-2',
            'quota' => 80,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_delete_admission_path_without_inquiries(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.admission-paths.destroy', $path))
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('admission_paths', ['id' => $path->id]);
    }

    public function test_admission_path_with_inquiries_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $path = AdmissionPath::factory()->create();
        Inquiry::factory()->create(['admission_path_id' => $path->id]);

        $this->actingAs($admin)
            ->delete(route('admin.admission-paths.destroy', $path))
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('error', fn ($message) => str_contains($message, 'peminat'));

        $this->assertDatabaseHas('admission_paths', ['id' => $path->id]);
    }

    public function test_editor_gets_forbidden_on_all_admission_path_routes(): void
    {
        $editor = User::factory()->editor()->create();
        $path = AdmissionPath::factory()->create();

        $this->actingAs($editor);

        $this->get(route('admin.admission-paths.index'))->assertForbidden();
        $this->get(route('admin.admission-paths.create'))->assertForbidden();
        $this->post(route('admin.admission-paths.store'), $this->validPayload())->assertForbidden();
        $this->get(route('admin.admission-paths.edit', $path))->assertForbidden();
        $this->put(route('admin.admission-paths.update', $path), $this->validPayload())->assertForbidden();
        $this->delete(route('admin.admission-paths.destroy', $path))->assertForbidden();

        $this->assertDatabaseCount('admission_paths', 1);
        $this->assertDatabaseHas('admission_paths', [
            'id' => $path->id,
            'name' => $path->name,
        ]);
    }
}
