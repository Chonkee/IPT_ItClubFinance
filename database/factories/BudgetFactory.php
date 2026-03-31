<?php

namespace Database\Factories;

use App\Models\Budget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    protected $model = Budget::class;

    public function definition(): array
    {
        return [
            'academic_year' => fake()->randomElement(['2023-2024', '2024-2025']),
            'semester' => fake()->randomElement(['1', '2']),
            'category' => fake()->randomElement(['Operational', 'Projects', 'Events', 'Supplies']),
            'allocated_amount' => fake()->randomFloat(2, 1000, 50000),
            'period' => fake()->randomElement(['Monthly', 'Quarterly', 'Semestral']),
            'description' => fake()->sentence(),
        ];
    }
}

