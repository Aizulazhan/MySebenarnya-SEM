<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'userID' => \App\Models\User::factory(),
            'title' => $this->faker->sentence,
            'evidence' => $this->faker->word . '.jpg',
            'submissionDate' => $this->faker->date,
            'inquiryStatus' => $this->faker->randomElement(['underReview', 'underInvestigate', 'true', 'fake', 'rejected', 'lackOfInfo']),
            'categoryName' => $this->faker->word,
            'categoryDescription' => $this->faker->sentence,
        ];
    }
}
