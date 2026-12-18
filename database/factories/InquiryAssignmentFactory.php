<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InquiryAssignment>
 */
class InquiryAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'adminID' => \App\Models\Administrator::factory(),
            'inquiryID' => \App\Models\Inquiry::factory(),
            'agencyID' => \App\Models\Agency::factory(),
            'assignDate' => $this->faker->dateTimeBetween('2020-01-01', '2022-12-31')->format('Y-m-d'),
            'comments' => $this->faker->sentence,
            'assignmentStatus' => $this->faker->randomElement(['true', 'false']),
            'rejectionReason' => $this->faker->sentence,
            'note' => $this->faker->paragraph,
            'file_path' => 'evidence/' . $this->faker->word . '.pdf',
            'explanation' => $this->faker->sentence,
        ];
    }
}
