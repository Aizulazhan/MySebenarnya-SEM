<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender' => \App\Models\Agency::factory(),
            'senderType' => $this->faker->randomElement(['user', 'admin', 'agency']),
            'receiver' => \App\Models\Administrator::factory(),
            'receiverType' => $this->faker->randomElement(['user', 'admin', 'agency']),
            'assignmentID' => \App\Models\InquiryAssignment::factory(),
            'notification_type' => $this->faker->randomElement(['progressNote', 'message']),
            'message' => $this->faker->sentence,
        ];
    }
}
