<?php

namespace App\Models;

use Carbon\Carbon;

/**
 * PerishableItem — Barang mudah rusak/basi (expiry-sensitive).
 *
 * INHERITANCE: Extends InventoryItem (parent class).
 * ENCAPSULATION: Expiry validation is internal to this class.
 * POLYMORPHISM: Overrides getConditionStatus() with expiry-based logic.
 */
class PerishableItem extends InventoryItem
{
    protected static function booted(): void
    {
        static::addGlobalScope('type', function ($query) {
            $query->where('type', 'perishable');
        });
    }

    protected static function booting(): void
    {
        static::creating(function ($model) {
            $model->type = 'perishable';
        });
    }
    /**
     * POLYMORPHISM: Evaluates condition based on expiry date.
     *
     * Returns 'danger' if expired, 'warning' if expiring within 7 days,
     * 'success' if still fresh, 'secondary' if no expiry date set.
     */
    public function getConditionStatus(): string
    {
        if (!$this->expiry_date) {
            return 'secondary';
        }

        $now = Carbon::now();
        $expiry = Carbon::parse($this->expiry_date);

        if ($expiry->isPast()) {
            return 'danger'; // Expired
        }

        if ($expiry->diffInDays($now) <= 7) {
            return 'warning'; // Expiring soon
        }

        return 'success'; // Fresh
    }

    /**
     * POLYMORPHISM: Returns human-readable condition label.
     */
    public function getConditionLabel(): string
    {
        if (!$this->expiry_date) {
            return 'Tanpa Kedaluwarsa';
        }

        $now = Carbon::now();
        $expiry = Carbon::parse($this->expiry_date);
        $diff = $expiry->diffInDays($now, false);

        if ($expiry->isPast()) {
            return 'Kedaluwarsa (' . abs($diff) . ' hari lalu)';
        }

        if ($diff <= 7) {
            return 'Segera Kedaluwarsa ('.$diff.' hari)';
        }

        return 'Segar ('.$diff.' hari tersisa)';
    }

    /**
     * ENCAPSULATION: Validates item is not expired before stock-out.
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return Carbon::parse($this->expiry_date)->isPast();
    }

    /**
     * Override: Prevent stock-out for expired items.
     */
    public function removeStock(int $amount): void
    {
        if ($this->isExpired()) {
            throw new \RuntimeException('Tidak dapat mengeluarkan barang kedaluwarsa.');
        }
        parent::removeStock($amount);
    }
}
