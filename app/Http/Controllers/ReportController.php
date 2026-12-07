<?php

namespace App\Http\Controllers;
use App\Models\Product;

class ReportController extends Controller
{
    public function lowstock()
    {
        $products = Product::with('category')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock', 'asc')
            ->paginate(20);

        return view('reports.index', compact('products'));
    }
}