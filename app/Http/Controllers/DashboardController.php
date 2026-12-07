<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock', 'asc')
            ->get();

        $lowStockCount = $lowStockProducts->count();
        $totalInventoryValue = Product::selectRaw('SUM(price * stock) as total_value')->value('total_value') ?? 0;

        $recentMovements = StockMovement::with('product')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalStock',
            'lowStockProducts',
            'lowStockCount',
            'totalInventoryValue',
            'recentMovements'
        ));
    }
}