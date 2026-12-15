<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id', 'name', 'barcode', 'purchase_price', 'sale_price',
        'quantity', 'min_quantity', 'image', 'production_date', 'expiry_date', 'has_package',
        'package_name', 'units_per_package'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'production_date' => 'date',
        'expiry_date' => 'date',
        'has_package' => 'boolean',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'min_quantity');
    }

    public static function findByBarcode(string $barcode, bool $inStockOnly = false): ?self
    {
        $query = static::where('barcode', trim($barcode));

        if ($inStockOnly) {
            $query->inStock();
        }

        return $query->first();
    }

    public function quantityFromInput(array $input): int
    {
        if ($this->has_package && $this->units_per_package) {
            $packages = (int) ($input['number_of_packages'] ?? 0);
            $singles = (int) ($input['number_of_single_units'] ?? 0);

            return ($packages * (int) $this->units_per_package) + $singles;
        }

        return (int) ($input['actual_quantity'] ?? $input['quantity'] ?? 0);
    }

    public function isOutOfStock(): bool
    {
        return $this->quantity <= 0;
    }

    public function isLowStock(): bool
    {
        return $this->quantity > 0 && $this->quantity <= $this->min_quantity;
    }

    public function needsReorder(): bool
    {
        return $this->quantity <= $this->min_quantity;
    }

    /**
     * Get formatted stock display for package products.
     * For packaged products: returns "X package_name + Y piece"
     * For non-packaged: returns total quantity as number
     */
    public function getFormattedStock(): string
    {
        if (!$this->has_package || !$this->units_per_package) {
            return (string) $this->quantity;
        }

        $packages = intdiv($this->quantity, $this->units_per_package);
        $remaining = $this->quantity % $this->units_per_package;

        if ($remaining === 0) {
            return "{$packages} {$this->package_name}";
        }

        return "{$packages} {$this->package_name} + {$remaining} piece";
    }

    /**
     * Get only the package count for packaged products.
     */
    public function getPackageCount(): int
    {
        if (!$this->has_package || !$this->units_per_package) {
            return 0;
        }

        return intdiv($this->quantity, $this->units_per_package);
    }

    /**
     * Get only the remaining single units for packaged products.
     */
    public function getRemainingUnits(): int
    {
        if (!$this->has_package || !$this->units_per_package) {
            return 0;
        }

        return $this->quantity % $this->units_per_package;
    }

}

