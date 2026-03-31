<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use App\Models\Expense;
use App\Models\Budget;
use App\Models\FundCollection;
use App\Models\FundLog;
use App\Models\FundSummary;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(6)->create();

        Member::factory(20)->create();

        Budget::factory(6)->sequence(
            ['academic_year' => '2023-2024', 'semester' => '1'],
            ['academic_year' => '2023-2024', 'semester' => '2'],
            ['academic_year' => '2024-2025', 'semester' => '1'],
            ['academic_year' => '2024-2025', 'semester' => '2'],
            ['academic_year' => '2025-2026', 'semester' => '1'],
            ['academic_year' => '2025-2026', 'semester' => '2'],
        )->create();

        FundCollection::factory(50)->create();

        Expense::factory(30)->create();

        FundLog::factory(40)->create();

        FundSummary::factory()->create();
    }
}
