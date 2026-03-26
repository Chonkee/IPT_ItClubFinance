<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'current_balance',
    ];

    protected function casts(): array
    {
        return [
            'current_balance' => 'decimal:2',
        ];
    }

    public static function updateBalance($balance)
    {
        $summary = self::firstOrCreate(['id' => 1]);
        $summary->update(['current_balance' => $balance]);
    }

    public static function getBalance()
    {
        return self::firstOrCreate(['id' => 1])->current_balance ?? 0;
    }
}
