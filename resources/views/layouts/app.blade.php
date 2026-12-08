<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hardware Inventory')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="px-6 py-5 border-b border-slate-800">
                    <span class="text-lg font-bold tracking-wide text-emerald-400">Hardware POS System</span>
                    <p class="text-xs text-slate-400 mt-0.5">Store Management</p>
                </div>

                <nav class="px-3 py-4 space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Inventory
                    </a>
                    <a href="{{ route('movements.index') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('movements.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Stock Movements
                    </a>
                    <a href="{{ route('reports.index') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('reports.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Low Stock Report
                    </a>
                    <a href="{{ route('categories.index') }}"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Categories
                    </a>
                </nav>
            </div>
        
            <div class="px-6 py-4 border-t border-slate-800 text-xs text-slate-400">
                Branch: Main Store
            </div>
        </aside>

        <!-- Right main content -->
        <main class="flex-1 p-6 md:p-8 overflow-x-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>