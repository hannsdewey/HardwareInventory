<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $sku = trim((string) $request->input('sku'));
        $date = $request->input('date');

        $movements = StockMovement::with('product')
            ->when($sku !== '', function ($query) use ($sku) {
                $query->whereHas('product', function ($productQuery) use ($sku) {
                    $productQuery->where('sku', 'like', "%{$sku}%");
                });
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('created_at', $date);
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('movements.index', compact('movements', 'sku', 'date'));
    }
}