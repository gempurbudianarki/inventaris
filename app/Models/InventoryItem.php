<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * InventoryItem — Base class implementing shared inventory logic.
 * 
 * ENCAPSULATION:
 *   - Quantity manipulation is encapsulated via addStock() / removeStock().
 *   - Internal validation prevents negative stock on stock-out.
 * 
 * INHERITANCE:
 *   - PerishableItem and DurableItem extend this class with specialized behavior.
 * 
 * POLYMORPHISM:
 *   - getConditionStatus() is overridden by child classes for different evaluation logic.
 */
class InventoryItem extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'sku',
        'name',
        'type',
        'quantity',
        'min_stock_threshold',
        'unit',
        'unit_price',
        'supplier_id',
        'expiry_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'min_stock_threshold' => 'integer',
            'unit_price' => 'decimal:2',
            'expiry_date' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'item_id');
    }

    /**
     * ENCAPSULATION: Protected method to prevent negative stock.
     * Only accessible through addStock() / removeStock().
     */
    protected function validateQuantity(int $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero.');
        }
    }

    /**
     * ENCAPSULATION: Validates stock-out does not exceed current quantity.
     */
    protected function validateStockOut(int $amount): void
    {
        $this->validateQuantity($amount);
        if ($amount > $this->quantity) {
            throw new \RuntimeException("Stok tidak mencukupi! Tersedia: {$this->quantity}, diminta: {$amount}");
        }
    }

    /**
     * ENCAPSULATION: Add stock (stock-in).
     */
    public function addStock(int $amount): void
    {
        $this->validateQuantity($amount);
        $this->quantity += $amount;
        $this->save();
    }

    /**
     * ENCAPSULATION: Remove stock (stock-out) with validation.
     */
    public function removeStock(int $amount): void
    {
        $this->validateStockOut($amount);
        $this->quantity -= $amount;
        $this->save();
    }

    /**
     * Check if stock is below minimum threshold.
     */
    public function isLowStock(): bool
    {
        return $this->quantity <= $this->min_stock_threshold;
    }

    /**
     * Get stock status badge class.
     */
    public function getStockStatus(): string
    {
        if ($this->quantity <= 0) {
            return 'danger';
        }
        if ($this->isLowStock()) {
            return 'warning';
        }
        return 'success';
    }

    /**
     * Get stock status label.
     */
    public function getStockStatusLabel(): string
    {
        if ($this->quantity <= 0) {
            return 'Habis';
        }
        if ($this->isLowStock()) {
            return 'Stok Rendah';
        }
        return 'Tersedia';
    }

    /**
     * POLYMORPHISM: Default condition status — child classes override.
     * PerishableItem checks expiry date. DurableItem checks age/warranty.
     */
    public function getConditionStatus(): string
    {
        return match ($this->type) {
            'perishable' => (new PerishableItem($this->getAttributes()))->getConditionStatus(),
            'durable' => (new DurableItem($this->getAttributes()))->getConditionStatus(),
            default => 'secondary',
        };
    }

    /**
     * POLYMORPHISM: Default condition label — child classes override.
     */
    public function getConditionLabel(): string
    {
        return match ($this->type) {
            'perishable' => (new PerishableItem($this->getAttributes()))->getConditionLabel(),
            'durable' => (new DurableItem($this->getAttributes()))->getConditionLabel(),
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Generate new SKU code automatically.
     */
    public static function generateSku(string $type): string
    {
        $prefix = match ($type) {
            'perishable' => 'PRS',
            'durable' => 'DRB',
            default => 'INV',
        };
        $last = static::where('type', $type)->latest('id')->first();
        $num = $last ? ((int) substr($last->sku, -6)) + 1 : 1;
        return $prefix . str_pad((string) $num, 6, '0', STR_PAD_LEFT);
    }
}
