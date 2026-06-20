<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\PerishableItem;
use App\Models\DurableItem;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * POLYMORPHISM: Instantiates correct child class based on item type.
     */
    private function resolveItem(InventoryItem $item): InventoryItem
    {
        if ($item->type === 'perishable') {
            $instance = new PerishableItem($item->getAttributes());
            $instance->exists = true;
            $instance->setRawAttributes($item->getAttributes(), true);
            return $instance;
        }

        $instance = new DurableItem($item->getAttributes());
        $instance->exists = true;
        $instance->setRawAttributes($item->getAttributes(), true);
        return $instance;
    }

    public function index(Request $request)
    {
        $query = InventoryItem::with('supplier');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'low' => $query->whereColumn('quantity', '<=', 'min_stock_threshold'),
                'out' => $query->where('quantity', '<=', 0),
                'ok' => $query->whereColumn('quantity', '>', 'min_stock_threshold'),
                default => null,
            };
        }

        $items = $query->latest()->paginate(15)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('items.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:perishable,durable',
            'quantity' => 'required|integer|min:0',
            'min_stock_threshold' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'expiry_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $validated['sku'] = InventoryItem::generateSku($validated['type']);

        DB::transaction(function () use ($validated) {
            $item = InventoryItem::create($validated);

            if ($validated['quantity'] > 0) {
                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $validated['quantity'],
                    'reference_number' => StockTransaction::generateReferenceNumber('in'),
                    'notes' => 'Stok awal barang baru',
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan dengan SKU: ' . $validated['sku']);
    }

    public function show(InventoryItem $item)
    {
        $item = $this->resolveItem($item);
        $item->load(['supplier', 'stockTransactions' => fn($q) => $q->latest()->take(20)]);

        return view('items.show', compact('item'));
    }

    public function edit(InventoryItem $item)
    {
        $item = $this->resolveItem($item);
        $suppliers = Supplier::orderBy('name')->get();
        return view('items.edit', compact('item', 'suppliers'));
    }

    public function update(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:perishable,durable',
            'min_stock_threshold' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'expiry_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        if ($validated['type'] !== $item->type && $validated['type'] === 'durable') {
            $validated['expiry_date'] = null;
        }

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(InventoryItem $item)
    {
        $item->delete();
        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    // Stock Management

    public function stockInForm(InventoryItem $item)
    {
        $item = $this->resolveItem($item);
        return view('transactions.create', ['item' => $item, 'mode' => 'in']);
    }

    public function stockOutForm(InventoryItem $item)
    {
        $item = $this->resolveItem($item);
        return view('transactions.create', ['item' => $item, 'mode' => 'out']);
    }

    public function stockIn(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = $this->resolveItem($item);

        DB::transaction(function () use ($item, $validated) {
            $item->addStock($validated['quantity']);

            StockTransaction::create([
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'reference_number' => StockTransaction::generateReferenceNumber('in'),
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('items.show', $item)
            ->with('success', "Stok masuk sebanyak {$validated['quantity']} berhasil.");
    }

    public function stockOut(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = $this->resolveItem($item);

        try {
            DB::transaction(function () use ($item, $validated) {
                // ENCAPSULATION: internal validation prevents negative stock
                $item->removeStock($validated['quantity']);

                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'out',
                    'quantity' => $validated['quantity'],
                    'reference_number' => StockTransaction::generateReferenceNumber('out'),
                    'notes' => $validated['notes'] ?? null,
                    'user_id' => auth()->id(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('items.show', $item)
            ->with('success', "Stok keluar sebanyak {$validated['quantity']} berhasil.");
    }
}
