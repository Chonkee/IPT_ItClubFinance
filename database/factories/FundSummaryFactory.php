<?php

namespace Database\Factories;

use App\Models\FundSummary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundSummary>
 */
class FundSummaryFactory extends Factory
{
    protected $model = FundSummary::class;

    public function definition(): array
    {
        return [
            'current_balance' => fake()->randomFloat(2, 5000, 100000),
        ];
    }
}

