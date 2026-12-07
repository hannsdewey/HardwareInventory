<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
   // 1. READ + SEARCH + CATEGORY FILTER
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                     
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    // 2. CREATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'nullable|exists:categories,id',
            'sku'           => 'required|unique:products,sku',
            'name'          => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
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

    // <--- ADDED: wraps +1 stock update + stock_in log together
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

// 4. CUSTOM QUANTITY ADJUSTMENT (IN / OUT)
    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'direction' => 'required|in:in,out',
            'quantity'  => 'required|integer|min:1',
            'notes'     => 'nullable|string|max:255',
        ]);

        $qty = (int) $validated['quantity'];

        if ($validated['direction'] === 'out' && $product->stock < $qty) {
            return redirect()
                ->route('products.index')
                ->with('error', "Cannot deduct {$qty}: only {$product->stock} unit(s) available in stock.");
        }

        DB::transaction(function () use ($product, $validated, $qty) {
            $before = $product->stock;
            $isStockIn = $validated['direction'] === 'in';

            $after = $isStockIn ? $before + $qty : $before - $qty;
            $change = $isStockIn ? $qty : -$qty;

            $product->update([
                'stock' => $after,
            ]);

            StockMovement::create([
                'product_id'      => $product->id,
                'type'            => $isStockIn ? 'stock_in' : 'stock_out',
                'quantity_change' => $change,
                'stock_before'    => $before,
                'stock_after'     => $after,
                'notes'           => $validated['notes'] ?: ($isStockIn ? "Stock in (+{$qty})" : "Stock out (-{$qty})"),
            ]);
        });

        $message = $validated['direction'] === 'in'
            ? "Added {$qty} unit(s) to {$product->name}."
            : "Deducted {$qty} unit(s) from {$product->name}.";

        return redirect()->route('products.index')->with('success', $message);
    }

    // 5. STOCK OUT
    public function stockOut(Product $product)
    {
        if ($product->stock <= 0) {
            return redirect()->route('products.index')->with('error', 'Cannot deduct stock: item is already out of stock.');
        }
    // <--- ADDED: wraps -1 stock decrement + stock_out log together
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

    // 6. DELETE
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
    
    // 7. EDIT PRODUCT DETAILS (WITHOUT CHANGING STOCK OR LOGGING A MOVEMENT)
    public function updateDetails(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku'           => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'name'          => 'required|string|max:255',
            'category_id'   => 'nullable|exists:categories,id',
            'price'         => 'required|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', "Updated details for {$product->name}.");
    }
}

