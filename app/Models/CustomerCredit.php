<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'sale_id',
        'user_id',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', 'unpaid')->where('remaining_amount', '>', 0);
    }

    public static function createForSale(Sale $sale, ?string $notes = null): self
    {
        return static::create([
            'customer_id' => $sale->customer_id,
            'sale_id' => $sale->id,
            'user_id' => $sale->user_id,
            'total_amount' => $sale->total,
            'paid_amount' => 0,
            'remaining_amount' => $sale->total,
            'status' => 'unpaid',
            'notes' => $notes,
        ]);
    }

    public function applyPayment(float $amount): float
    {
        if ($amount <= 0 || $this->status === 'paid') {
            return $amount;
        }

        $applied = min($amount, (float) $this->remaining_amount);
        $this->paid_amount = (float) $this->paid_amount + $applied;
        $this->remaining_amount = max(0, (float) $this->remaining_amount - $applied);

        if ($this->remaining_amount <= 0) {
            $this->remaining_amount = 0;
            $this->status = 'paid';
        }

        $this->save();

        return $amount - $applied;
    }
}
