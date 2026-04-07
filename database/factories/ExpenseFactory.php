<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['supplies', 'event', 'misc']),
            'amount' => fake()->randomFloat(2, 50, 5000),
            'description' => fake()->sentence(),
            'receipt_no' => 'REC' . fake()->unique()->numberBetween(1000, 9999),
            'approved_by' => \App\Models\User::factory(),
            'expense_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'budget_id' => function () {
                return \App\Models\Budget::count()
                    ? \App\Models\Budget::inRandomOrder()->first()->id
                    : \App\Models\Budget::factory();
            },
        ];
    }
}

