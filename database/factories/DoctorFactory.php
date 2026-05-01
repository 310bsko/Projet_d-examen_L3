<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'specialty' => fake()->randomElement(['Généraliste', 'Cardiologue', 'Dermatologue', 'Pédiatre', 'Ophtalmologue', 'Dentiste', 'Gynécologue']),
            'city' => fake()->city(),
            'address' => fake()->streetAddress(),
            'bio' => fake()->realText(200),
        ];
    }
}
