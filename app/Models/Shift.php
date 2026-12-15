<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'user_id',
        'opened_at',
        'closed_at',
        'opening_balance',
        'total_sales',
        'total_returns',
        'net_total',
        'expected_cash',
        'actual_cash',
        'difference',
        'total_profit',
        'sales_count',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_balance' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_returns' => 'decimal:2',
        'net_total' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'difference' => 'decimal:2',
        'total_profit' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }

    public static function findOpenFor(?int $userId = null): ?self
    {
        return static::where('user_id', $userId ?? auth()->id())
            ->whereNull('closed_at')
            ->first();
    }

    public static function openFor(
        ?int $userId = null,
        string $logMessage = 'فتح شيفت',
        ?float $openingBalance = null
    ): self
    {
        $userId ??= auth()->id();

        if ($existing = static::findOpenFor($userId)) {
            return $existing;
        }

        $openingBalance ??= static::suggestedOpeningBalance($userId);

        $shift = static::create([
            'user_id' => $userId,
            'opened_at' => now(),
            'opening_balance' => $openingBalance,
            'total_sales' => 0,
            'total_returns' => 0,
            'net_total' => 0,
            'expected_cash' => 0,
            'total_profit' => 0,
            'sales_count' => 0,
        ]);

        $userName = User::find($userId)?->name ?? $userId;
        ActivityLog::log('shift_opened', static::class, $shift->id, "{$logMessage}: {$userName}");

        return $shift;
    }

    public static function suggestedOpeningBalance(?int $userId = null): float
    {
        $userId ??= auth()->id();

        $previousShift = static::where('user_id', $userId)
            ->whereNotNull('closed_at')
            ->orderByDesc('closed_at')
            ->first();

        if (! $previousShift) {
            return 0.0;
        }

        return (float) (
            $previousShift->actual_cash !== null
                ? $previousShift->actual_cash
                : $previousShift->opening_balance
        );
    }

    /**
     * @return array{total_sales: float, total_returns: float, net_total: float, expected_cash: float}
     */
    public function financialSummary(): array
    {
        $totalSales = (float) $this->sales()->sum('total');
        $totalReturns = (float) ReturnModel::whereHas(
            'sale',
            fn ($q) => $q->where('shift_id', $this->id)
        )->sum('amount');
        $netTotal = $totalSales - $totalReturns;
        $cashSales = (float) $this->sales()->where('payment_method', 'cash')->sum('total');
        $cashReturns = (float) ReturnModel::whereHas(
            'sale',
            fn ($q) => $q->where('shift_id', $this->id)->where('payment_method', 'cash')
        )->sum('amount');
        $expectedCash = (float) $this->opening_balance + $cashSales - $cashReturns;

        return [
            'total_sales' => $totalSales,
            'total_returns' => $totalReturns,
            'net_total' => $netTotal,
            'expected_cash' => $expectedCash,
        ];
    }

    public function closeWithActualCash(float $actualCash): void
    {
        $summary = $this->financialSummary();
        $difference = $actualCash - $summary['expected_cash'];

        $this->update([
            'closed_at' => now(),
            'total_sales' => $summary['total_sales'],
            'total_returns' => $summary['total_returns'],
            'net_total' => $summary['net_total'],
            'expected_cash' => $summary['expected_cash'],
            'actual_cash' => $actualCash,
            'difference' => $difference,
            'sales_count' => $this->sales()->count(),
        ]);
    }
}
