<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\PerishableItem;
use App\Models\DurableItem;

class DashboardController extends Controller
{
    public function index()
    {
        $items = InventoryItem::all();

        $totalItems = $items->count();
        $totalQuantity = $items->sum('quantity');
        $totalSuppliers = Supplier::count();
        $totalValue = $items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $lowStockItems = $items->filter(fn($item) => $item->isLowStock());
        $outOfStock = $items->filter(fn($item) => $item->quantity <= 0);

        $recentTransactions = StockTransaction::with('item', 'user')
            ->latest()
            ->take(10)
            ->get();

        $perishableCount = $items->where('type', 'perishable')->count();
        $durableCount = $items->where('type', 'durable')->count();

        $expiringSoon = $items->filter(function ($item) {
            if ($item->type !== 'perishable') return false;
            $instance = new PerishableItem($item->getAttributes());
            $instance->exists = true;
            return $instance->getConditionStatus() === 'warning' || $instance->getConditionStatus() === 'danger';
        });

        $thisMonthIn = StockTransaction::where('type', 'in')
            ->whereMonth('created_at', now()->month)
            ->sum('quantity');

        $thisMonthOut = StockTransaction::where('type', 'out')
            ->whereMonth('created_at', now()->month)
            ->sum('quantity');

        return view('dashboard', compact(
            'totalItems', 'totalQuantity', 'totalSuppliers', 'totalValue',
            'lowStockItems', 'outOfStock', 'recentTransactions',
            'perishableCount', 'durableCount', 'expiringSoon',
            'thisMonthIn', 'thisMonthOut'
        ));
    }
}
