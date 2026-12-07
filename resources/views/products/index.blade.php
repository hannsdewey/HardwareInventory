@extends('layouts.app')

@section('title', 'Hardware Store Inventory')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <h1 class="text-2xl font-bold text-emerald-700">Hardware Store Inventory</h1>

        @if (session('success'))
            <div class="p-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-lg bg-red-100 border border-red-300 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-lg bg-red-100 border border-red-300 text-red-800">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="bg-white p-4 rounded-xl shadow-sm flex flex-wrap gap-3 items-center">
            @csrf
            <input type="text" name="sku" value="{{ old('sku') }}" placeholder="SKU (e.g. CEM-01)" class="border rounded-lg px-3 py-2 flex-1 min-w-[140px]">
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Product Name" class="border rounded-lg px-3 py-2 flex-1 min-w-[160px]">
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Price (PHP)" class="border rounded-lg px-3 py-2 w-36">
            <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Stock" class="border rounded-lg px-3 py-2 w-28">
            <select name="category_id" class="border rounded-lg px-3 py-2 bg-white min-w-[160px]">
            <option value="">Select Category</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
            {{ $category->name }}</option>
            @endforeach
            </select>
            <input type="number" name="reorder_level" min="0" value="{{ old('reorder_level', 10) }}" placeholder="Reorder At" class="border rounded-lg px-3 py-2 w-32">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg">
                + Add Item
            </button>
        </form>

        <form id="adjustStockForm" action="" method="POST"onsubmit="this.action = '{{ url('/products') }}/' + document.getElementById('adjust_product_id').value + '/adjust';"class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex flex-wrap gap-3 items-center">
            @csrf
            @method('PATCH')

            <select id="adjust_product_id" class="border rounded-lg px-3 py-2 bg-white flex-1 min-w-[180px]" required>
                <option value="">Select Product...</option>
                @foreach ($products as $item)
                    <option value="{{ $item->id }}">{{ $item->sku }} — {{ $item->name }} (Stock: {{ $item->stock }})</option>
                @endforeach
            </select>

            <select name="direction" class="border rounded-lg px-3 py-2 bg-white w-36" required>
                <option value="in">Stock In (+)</option>
                <option value="out">Stock Out (-)</option>
            </select>

            <input type="number" name="quantity" min="1" placeholder="Qty" class="border rounded-lg px-3 py-2 w-24" required>

            <input type="text" name="notes" placeholder="Reason / Note (optional)" class="border rounded-lg px-3 py-2 flex-1 min-w-[180px]">

            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-lg">
                Apply Adjustment
            </button>
        </form>

        <form action="{{ route('products.index') }}" method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by SKU or Product Name..." class="border rounded-lg px-4 py-2 flex-1 bg-white">
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-2 rounded-lg">
                Search
            </button>
        </form>

        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-4">SKU</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Price</th>
                        <th class="py-3 px-4">Stock</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($products as $product)
                        <tr>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $product->sku }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $product->name }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">₱{{ $product->price }}</td>
                            <td class="py-3 px-4 {{ $product->stock <= $product->reorder_level ? 'text-red-600 font-bold' : 'text-slate-700' }}">
                            {{ $product->stock }}<span class="text-xs font-normal text-slate-400">/ min {{ $product->reorder_level }}</span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center justify-start gap-1.5">
                                    <form action="{{ route('products.update', $product) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                            +1 Stock
                                        </button>
                                    </form>

                                    <form action="{{ route('products.stock-out', $product) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                            -1 Stock
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        onclick="openEditModal(this)"
                                        data-url="{{ route('products.updateDetails', $product) }}"
                                        data-sku="{{ $product->sku }}"
                                        data-name="{{ $product->name }}"
                                        data-category-id="{{ $product->category_id ?? '' }}"
                                        data-price="{{ $product->price }}"
                                        data-reorder-level="{{ $product->reorder_level }}"
                                        class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Edit
                                    </button>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-4 text-center text-slate-500">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-------- Edit Product Modal -------->
    
    <div id="editProductModal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white w-full max-w-lg rounded-xl shadow-lg border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between border-b pb-3">
            <h2 class="text-lg font-bold text-slate-900">Edit Product Details</h2>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none">
                &times;
            </button>
        </div>

        <form id="editProductForm" action="" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_sku" class="block text-xs font-semibold uppercase text-slate-500 mb-1">SKU</label>
                    <input type="text" id="edit_sku" name="sku" required class="w-full border rounded-lg px-3 py-2 text-sm font-mono">
                </div>

                <div>
                    <label for="edit_category_id" class="block text-xs font-semibold uppercase text-slate-500 mb-1">Category</label>
                    <select id="edit_category_id" name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
                        <option value="">No Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="edit_name" class="block text-xs font-semibold uppercase text-slate-500 mb-1">Product Name</label>
                <input type="text" id="edit_name" name="name" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_price" class="block text-xs font-semibold uppercase text-slate-500 mb-1">Price (₱)</label>
                    <input type="number" step="0.01" min="0" id="edit_price" name="price" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="edit_reorder_level" class="block text-xs font-semibold uppercase text-slate-500 mb-1">Reorder Level</label>
                    <input type="number" min="0" id="edit_reorder_level" name="reorder_level" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-semibold px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(button) {
        const modal = document.getElementById('editProductModal');
        const form = document.getElementById('editProductForm');

        form.action = button.dataset.url;
        document.getElementById('edit_sku').value = button.dataset.sku;
        document.getElementById('edit_name').value = button.dataset.name;
        document.getElementById('edit_category_id').value = button.dataset.categoryId;
        document.getElementById('edit_price').value = button.dataset.price;
        document.getElementById('edit_reorder_level').value = button.dataset.reorderLevel;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editProductModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection