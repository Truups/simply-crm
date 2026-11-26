<?php

namespace Database\Factories;

use App\Enums\LeadsStatus;
use App\Enums\Source;
use App\Models\Leads;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Leads>
 */
class LeadsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_name' => fake()->company(),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'source' => fake()->randomElement(Source::cases())->value,
            'status' => fake()->randomElement(LeadsStatus::cases())->value,
            'assigned_to' => User::factory(),
            'description' => fake()->sentence()
        ];
    }
}
