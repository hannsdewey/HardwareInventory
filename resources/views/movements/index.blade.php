@extends('layouts.app')

@section('title', 'Stock Movements')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-emerald-700">Stock Movements</h1>
            <a href="{{ route('products.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Back to Inventory
            </a>
        </div>

        {{-- <--- UPDATED: Added search/filter form for Product SKU and Date --}}
        <form action="{{ route('movements.index') }}" method="GET" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <label for="sku" class="block text-xs font-semibold uppercase text-slate-500 mb-1">
                    Product SKU
                </label>
                <input
                    type="text"
                    id="sku"
                    name="sku"
                    value="{{ $sku ?? '' }}" {{-- <--- UPDATED: Preserves searched SKU after submitting --}}
                    placeholder="e.g. CEM-01 or BLK-001"
                    class="w-full border rounded-lg px-3 py-2 text-sm"
                >
            </div>

            <div class="w-full sm:w-52">
                <label for="date" class="block text-xs font-semibold uppercase text-slate-500 mb-1">
                    Date
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ $date ?? '' }}" {{-- <--- UPDATED: Preserves selected date after submitting --}}
                    class="w-full border rounded-lg px-3 py-2 text-sm"
                >
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Filter
                </button>
                <a href="{{ route('movements.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-semibold px-4 py-2 rounded-lg">
                    Reset
                </a>
            </div>
        </form>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-4">Date & Time</th>
                        <th class="py-3 px-4">SKU</th>
                        <th class="py-3 px-4">Product</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Type</th>
                        <th class="py-3 px-4">Change</th>
                        <th class="py-3 px-4">Before &rarr; After</th>
                        <th class="py-3 px-4">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($movements as $movement)
                        <tr>
                            <td class="py-3 px-4 text-slate-500">{{ $movement->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $movement->product->sku ?? 'N/A' }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $movement->product->name ?? 'Deleted Item' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $movement->quantity_change >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper(str_replace('_', ' ', $movement->type)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-bold {{ $movement->quantity_change >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $movement->quantity_change > 0 ? '+' . $movement->quantity_change : $movement->quantity_change }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">
                                {{ $movement->stock_before }} &rarr; {{ $movement->stock_after }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $movement->notes ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 px-4 text-center text-slate-500">
                                No stock movements match your filter. {{-- <--- UPDATED: Reflects filtered/empty results --}}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- <--- UPDATED: Added pagination links (1, 2, 3, Next/Prev) below the table --}}
        <div>
            {{ $movements->links() }}
        </div>
    </div>
@endsection