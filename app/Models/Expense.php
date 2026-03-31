<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'amount',
        'description',
        'receipt_no',
        'approved_by',
        'expense_date',
        'budget_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'category' => 'string',
            'expense_date' => 'date',
        ];
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
