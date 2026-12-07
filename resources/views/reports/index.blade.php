@extends('layouts.app')

@section('title', 'Low Stock Reorder Report')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Low Stock Reorder Report</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('reports.lowStock.export') }}"
                   class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Export CSV
                </a>
                <a href="{{ route('products.index') }}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Go to Inventory
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-4">SKU</th>
                        <th class="py-3 px-4">Product</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Current Stock</th>
                        <th class="py-3 px-4">Reorder Level</th>
                        <th class="py-3 px-4">Suggested Restock (2x Min)</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($products as $item)
                        @php
                            $suggested = max(0, ($item->reorder_level * 2) - $item->stock);
                        @endphp
                        <tr>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $item->sku }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $item->category?->name ?? 'Uncategorized' }}</td>
                            <td class="py-3 px-4 font-bold text-red-600">{{ $item->stock }}</td>
                            <td class="py-3 px-4 text-slate-700">{{ $item->reorder_level }}</td>
                            <td class="py-3 px-4 font-semibold text-emerald-700">+{{ $suggested }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-slate-500">
                                No items are currently at or below their reorder level.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </div>
@endsection