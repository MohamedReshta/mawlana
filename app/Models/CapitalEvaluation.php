<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'initial_capital',
        'inventory_value',
        'cash',
        'customer_credits',
        'supplier_debts',
        'expenses',
        'net_capital',
        'difference',
    ];

    protected $casts = [
        'initial_capital' => 'decimal:2',
        'inventory_value' => 'decimal:2',
        'cash' => 'decimal:2',
        'customer_credits' => 'decimal:2',
        'supplier_debts' => 'decimal:2',
        'expenses' => 'decimal:2',
        'net_capital' => 'decimal:2',
        'difference' => 'decimal:2',
    ];
}
