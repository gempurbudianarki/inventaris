<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransaction::with(['item', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $transactions = $query->paginate(20)->withQueryString();

        $stats = [
            'total_in' => StockTransaction::where('type', 'in')->sum('quantity'),
            'total_out' => StockTransaction::where('type', 'out')->sum('quantity'),
            'count_in' => StockTransaction::where('type', 'in')->count(),
            'count_out' => StockTransaction::where('type', 'out')->count(),
        ];

        return view('transactions.index', compact('transactions', 'stats'));
    }
}
