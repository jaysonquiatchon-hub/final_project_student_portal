<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_number' => 'ENR-'.fake()->unique()->numerify('####-######'),
            'student_id' => Student::factory(),
            'program_id' => null,
            'academic_year' => now()->year.'-'.(now()->year + 1),
            'term' => fake()->randomElement(['1st', '2nd', 'Summer']),
            'status' => 'enrolled',
            'processed_at' => now(),
        ];
    }
}
