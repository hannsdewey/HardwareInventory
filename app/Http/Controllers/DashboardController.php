<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $lowStockProducts = Product::where('stock', '<=', 10)->orderBy('stock', 'asc')->get();
        $lowStockCount = $lowStockProducts->count();
        $totalInventoryValue = Product::selectRaw('SUM(price * stock) as total_value')->value('total_value') ?? 0;

        return view('dashboard.index', compact(
            'totalProducts',
            'totalStock',
            'lowStockProducts',
            'lowStockCount',
            'totalInventoryValue'
        ));
    }
}