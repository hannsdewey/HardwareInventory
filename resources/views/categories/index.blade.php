@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
            <a href="{{ route('products.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Go to Inventory
            </a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex flex-wrap gap-3 items-center">
            @csrf
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="New category name (e.g. Plumbing & Pipes)"
                required
                class="border rounded-lg px-3 py-2 text-sm flex-1 min-w-[220px]"
            >
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                + Add Category
            </button>
        </form>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-xs uppercase text-slate-500">
                        <th class="py-3 px-4">Category Name</th>
                        <th class="py-3 px-4">Products Assigned</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $category->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $category->products_count }}</td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category? Linked products will become uncategorized.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 px-4 text-center text-slate-500">
                                No categories created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection