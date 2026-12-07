@extends('layouts.app')

@section('title', 'Store Dashboard')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-emerald-700">Dashboard</h1>
            <a href="{{ route('products.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Manage Inventory
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">Total Products</p>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ $totalProducts }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">Total Stock Units</p>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ $totalStock }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">Low Stock Items (&le; 10)</p>
                <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-emerald-600' }} mt-2">{{ $lowStockCount }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">Inventory Value</p>
                <p class="text-2xl font-bold text-slate-900 mt-2">₱{{ number_format($totalInventoryValue, 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Low Stock Alerts (10 or Below)</h2>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-5">SKU</th>
                        <th class="py-3 px-5">Product Name</th>
                        <th class="py-3 px-5">Stock Left</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($lowStockProducts as $item)
                        <tr>
                            <td class="py-3 px-5 font-mono text-slate-600">{{ $item->sku }}</td>
                            <td class="py-3 px-5 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="py-3 px-5 font-bold text-red-600">{{ $item->stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 px-5 text-center text-slate-500">
                                All products have healthy stock levels above 10.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

         <!--------- Recent Stock Movements Section ----->

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Recent Stock Movements</h2>
                <a href="{{ route('movements.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                    View Full Log &rarr;
                </a>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-5">Time</th>
                        <th class="py-3 px-5">Product</th>
                        <th class="py-3 px-5">Category</th>
                        <th class="py-3 px-5">Type</th>
                        <th class="py-3 px-5">Change</th>
                        <th class="py-3 px-5">Before &rarr; After</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($recentMovements as $movement)
                    
                        <tr>
                            <td class="py-3 px-5 text-slate-500">{{ $movement->created_at->format('M d, h:i A') }}</td>
                            <td class="py-3 px-5 font-semibold text-slate-900">
                                {{ $movement->product->name ?? 'Deleted Item' }}
                                <span class="font-mono text-xs font-normal text-slate-500">({{ $movement->product->sku ?? 'N/A' }})</span>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            <td class="py-3 px-5">
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $movement->quantity_change >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper(str_replace('_', ' ', $movement->type)) }}
                                </span>
                            </td>
                            <td class="py-3 px-5 font-bold {{ $movement->quantity_change >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $movement->quantity_change > 0 ? '+' . $movement->quantity_change : $movement->quantity_change }}
                            </td>
                            <td class="py-3 px-5 font-mono text-slate-700">
                                {{ $movement->stock_before }} &rarr; {{ $movement->stock_after }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-5 text-center text-slate-500">
                                No stock movements recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection