<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'semester',
        'category',
        'allocated_amount',
        'period',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'decimal:2',
            'semester' => 'string',
        ];
    }

    public function getSpentAmountAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        return $this->allocated_amount - $this->spent_amount;
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'budget_id');
    }
}
