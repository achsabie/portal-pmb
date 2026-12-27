<?php

namespace Database\Factories;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'admission_path_id' => AdmissionPath::factory(),
            'study_program_id' => StudyProgram::factory(),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'school' => 'SMA Negeri '.fake()->numberBetween(1, 20).' '.fake()->city(),
            'message' => fake()->optional()->sentence(),
            'status' => Inquiry::STATUS_NEW,
        ];
    }
}
