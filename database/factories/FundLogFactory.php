<?php

namespace Database\Factories;

use App\Models\FundLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundLog>
 */
class FundLogFactory extends Factory
{
    protected $model = FundLog::class;

    public function definition(): array
    {
        return [
            'action' => fake()->randomElement(['created', 'updated', 'deleted']),
            'model_type' => fake()->randomElement(['FundCollection', 'Expense']),
            'model_id' => fake()->numberBetween(1, 100),
            'old_values' => ['amount' => fake()->randomFloat(2, 100, 1000)],
            'new_values' => ['amount' => fake()->randomFloat(2, 100, 1000)],
            'performed_by' => \App\Models\User::factory(),
        ];
    }
}

