<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryFormTest extends TestCase
{
    use RefreshDatabase;

    private function payload(AdmissionPath $path, StudyProgram $program, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nadia Putri Pratama',
            'email' => 'nadia@example.test',
            'phone' => '0812-3456-7890',
            'school' => 'SMKN 1 Kota Nusantara',
            'admission_path_id' => $path->id,
            'study_program_id' => $program->id,
            'message' => 'Informasi tentang beasiswa.',
            'consent' => '1',
        ], $overrides);
    }

    public function test_valid_inquiry_is_saved_and_success_message_is_shown(): void
    {
        $path = AdmissionPath::factory()->open()->create();
        $program = StudyProgram::factory()->create();

        $this->followingRedirects()
            ->post(route('inquiries.store'), $this->payload($path, $program))
            ->assertOk()
            ->assertSee('Formulir minat berhasil dikirim');

        $this->assertDatabaseCount('inquiries', 1);
        $this->assertDatabaseHas('inquiries', [
            'admission_path_id' => $path->id,
            'study_program_id' => $program->id,
            'name' => 'Nadia Putri Pratama',
            'email' => 'nadia@example.test',
            'phone' => '0812-3456-7890',
            'school' => 'SMKN 1 Kota Nusantara',
            'message' => 'Informasi tentang beasiswa.',
            'status' => Inquiry::STATUS_NEW,
        ]);
    }

    public function test_message_is_optional_and_new_inquiry_defaults_to_new_status(): void
    {
        $path = AdmissionPath::factory()->open()->create();
        $program = StudyProgram::factory()->create();

        $this->post(route('inquiries.store'), $this->payload($path, $program, [
            'message' => '',
        ]))->assertRedirect(route('inquiries.create'));

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Nadia Putri Pratama',
            'message' => null,
            'status' => Inquiry::STATUS_NEW,
        ]);
    }

    public function test_invalid_inquiry_is_rejected(): void
    {
        $this->from(route('inquiries.create'))
            ->post(route('inquiries.store'), [
                'name' => '',
                'email' => 'bukan-email',
                'phone' => '',
                'school' => '',
                'admission_path_id' => '',
                'study_program_id' => '',
                'consent' => '',
            ])
            ->assertRedirect(route('inquiries.create'))
            ->assertSessionHasErrors([
                'name',
                'email',
                'phone',
                'school',
                'admission_path_id',
                'study_program_id',
                'consent',
            ]);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_inquiry_for_closed_admission_path_is_rejected(): void
    {
        $program = StudyProgram::factory()->create();
        $closed = AdmissionPath::factory()->closed()->create();

        $this->from(route('inquiries.create'))
            ->post(route('inquiries.store'), $this->payload($closed, $program))
            ->assertRedirect(route('inquiries.create'))
            ->assertSessionHasErrors('admission_path_id');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_only_open_admission_paths_are_accepted(): void
    {
        $program = StudyProgram::factory()->create();
        $upcoming = AdmissionPath::factory()->upcoming()->create();
        $closed = AdmissionPath::factory()->closed()->create();
        $draft = AdmissionPath::factory()->open()->create(['is_published' => false]);

        foreach ([$upcoming, $closed, $draft] as $path) {
            $this->from(route('inquiries.create'))
                ->post(route('inquiries.store'), $this->payload($path, $program))
                ->assertRedirect(route('inquiries.create'))
                ->assertSessionHasErrors('admission_path_id');
        }

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_inquiry_submissions_are_throttled_to_five_per_minute(): void
    {
        $path = AdmissionPath::factory()->open()->create();
        $program = StudyProgram::factory()->create();
        $payload = $this->payload($path, $program);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('inquiries.store'), $payload)
                ->assertRedirect(route('inquiries.create'));
        }

        $this->post(route('inquiries.store'), $payload)
            ->assertStatus(429);

        $this->assertDatabaseCount('inquiries', 5);
    }
}
