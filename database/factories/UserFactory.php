<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'password' => Hash::make('password'),
            'fullname' => Str::limit(fake()->name(), 15, ''),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'thumbnail' => 'default.jpg',
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'roles' => 'customer',
            'created_by' => 0,
            'updated_by' => null,
            'status' => 1,
        ];
    }
}
