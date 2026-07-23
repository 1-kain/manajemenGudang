<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Warehouse $warehouse, Request $request)
    {
        if ($warehouse->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $query = $warehouse->histories()->latest();

        // Fitur Search pada History
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Tanpa Pagination (Ambil Seluruh Log)
        $histories = $query->paginate(50)->withQueryString();

        return view('histories.index', compact('warehouse', 'histories'));
    }
}
