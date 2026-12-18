<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InquiryProgress>
 */
class InquiryProgressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assignmentID' => \App\Models\InquiryAssignment::factory(),
            'inquiryID' => \App\Models\Inquiry::factory(),
            'userID' => \App\Models\User::factory(),
            'updateAt' => $this->faker->dateTimeBetween('2023-01-01', '2024-12-31')->format('Y-m-d'),
            'updateBy' => $this->faker->name,
            'tempStatus' => $this->faker->randomElement(['underReview', 'underInvestigate', 'true', 'fake', 'rejected', 'lackOfInfo']),
            'officerName' => $this->faker->name,
            'action' => $this->faker->paragraph,
        ];
    }
}
