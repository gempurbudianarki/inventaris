<?php

namespace App\Models;

use Carbon\Carbon;

/**
 * DurableItem — Barang tahan lama (non-expiry).
 *
 * INHERITANCE: Extends InventoryItem (parent class).
 * ENCAPSULATION: Condition evaluation logic internal to this class.
 * POLYMORPHISM: Overrides getConditionStatus() with longevity/condition logic.
 */
class DurableItem extends InventoryItem
{
    protected static function booted(): void
    {
        static::addGlobalScope('type', function ($query) {
            $query->where('type', 'durable');
        });
    }

    protected static function booting(): void
    {
        static::creating(function ($model) {
            $model->type = 'durable';
        });
    }
    /**
     * POLYMORPHISM: Evaluates condition based on item age and state.
     *
     * For durable items, condition is determined by how long the item has
     * been in inventory (created_at). Items stored over 365 days get
     * a warning, and items over 730 days are flagged.
     */
    public function getConditionStatus(): string
    {
        if (!$this->created_at) {
            return 'secondary';
        }

        $ageInDays = Carbon::parse($this->created_at)->diffInDays(Carbon::now());

        if ($ageInDays > 730) {
            return 'danger'; // Very old stock
        }

        if ($ageInDays > 365) {
            return 'warning'; // Aging stock
        }

        return 'success'; // Normal
    }

    /**
     * POLYMORPHISM: Returns human-readable condition label.
     */
    public function getConditionLabel(): string
    {
        if (!$this->created_at) {
            return 'Tidak Diketahui';
        }

        $ageInDays = Carbon::parse($this->created_at)->diffInDays(Carbon::now());

        if ($ageInDays > 730) {
            return 'Stok Lama (' . round($ageInDays / 365, 1) . ' tahun) — Perlu Review';
        }

        if ($ageInDays > 365) {
            return 'Stok Menua (' . round($ageInDays / 365, 1) . ' tahun)';
        }

        return 'Kondisi Baik (' . $ageInDays . ' hari di gudang)';
    }

    /**
     * ENCAPSULATION: Check if item is still under "warranty" period (1 year from entry).
     */
    public function isUnderWarranty(): bool
    {
        if (!$this->created_at) {
            return false;
        }
        return Carbon::parse($this->created_at)->diffInDays(Carbon::now()) <= 365;
    }
}
