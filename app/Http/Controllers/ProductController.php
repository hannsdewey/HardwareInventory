<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // 1. READ + SEARCH
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        })->latest()->get();

        return view('products.index', compact('products', 'search'));
    }

    // 2. CREATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'   => 'required|unique:products,sku',
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id'      => $product->id,
                    'type'            => 'initial',
                    'quantity_change' => $product->stock,
                    'stock_before'    => 0,
                    'stock_after'     => $product->stock,
                    'notes'           => 'Initial stock on item creation',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Product added!');
    }

    // 3. UPDATE
    public function update(Request $request, Product $product)
    {
        DB::transaction(function () use ($product) {
            $before = $product->stock;
            $after = $before + 1;

            $product->update([
                'stock' => $after,
            ]);

            StockMovement::create([
                'product_id'      => $product->id,
                'type'            => 'stock_in',
                'quantity_change' => 1,
                'stock_before'    => $before,
                'stock_after'     => $after,
                'notes'           => 'Stock updated (+1)',
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Stock updated!');
    }

    // 4. STOCK OUT
    public function stockOut(Product $product)
    {
        if ($product->stock <= 0) {
            return redirect()->route('products.index')->with('error', 'Cannot deduct stock: item is already out of stock.');
        }

        DB::transaction(function () use ($product) {
            $before = $product->stock;
            $product->decrement('stock');
            $after = $product->stock;

            StockMovement::create([
                'product_id'      => $product->id,
                'type'            => 'stock_out',
                'quantity_change' => -1,
                'stock_before'    => $before,
                'stock_after'     => $after,
                'notes'           => 'Stock deducted (-1)',
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Stock Deducted!');
    }

    // 5. DELETE
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}