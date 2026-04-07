<?php

namespace Database\Factories;

use App\Models\FundCollection;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundCollection>
 */
class FundCollectionFactory extends Factory
{
    protected $model = FundCollection::class;

    public function definition(): array
    {
        return [
            'member_id' => \App\Models\Member::factory(),
            'amount' => fake()->randomFloat(2, 100, 2000),
            'type' => fake()->randomElement(['dues', 'donation', 'event']),
            'description' => fake()->sentence(),
            'collected_by' => \App\Models\User::factory(),
            'collected_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

