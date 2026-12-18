<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agency>
 */
class AgencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile_photo'=> "https://i.pravatar.cc/400?img=" . $this->faker->numberBetween(1,70),
            'username' => $this->faker->userName,
            'agencyType' => $this->faker->randomElement(['Health', 'Education', 'Security']),
            'email' => $this->faker->unique()->safeEmail,
            'phoneNum' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'jurisdiction' => $this->faker->city,
            'password' => $this->faker->password,
        ];
    }
}
