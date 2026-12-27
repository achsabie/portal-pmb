<?php

namespace Database\Factories;

use App\Models\AdmissionPath;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AdmissionPath>
 */
class AdmissionPathFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Jalur '.Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'requirements' => fake()->paragraph(),
            'quota' => fake()->numberBetween(20, 150),
            'fee' => fake()->randomElement([0, 150000, 250000, 350000]),
            'opens_at' => now()->subDays(7),
            'closes_at' => now()->addDays(21),
            'is_published' => true,
        ];
    }

    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'opens_at' => now()->addDays(7),
            'closes_at' => now()->addDays(30),
            'is_published' => true,
        ]);
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'opens_at' => now()->subDays(7),
            'closes_at' => now()->addDays(21),
            'is_published' => true,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'opens_at' => now()->subDays(30),
            'closes_at' => now()->subDays(7),
            'is_published' => true,
        ]);
    }
}
