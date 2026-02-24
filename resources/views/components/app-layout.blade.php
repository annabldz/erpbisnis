@props(['title' => config('app.name', 'ERP')])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        const storedTheme = localStorage.getItem('theme');
        if (storedTheme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @stack('head')
</head>
<body class="h-full bg-pink-50 text-gray-900 dark:bg-pink-950 dark:text-gray-100">
<div class="min-h-screen flex">
    <aside class="w-64 shrink-0 border-r border-pink-200 bg-white/80 backdrop-blur dark:border-pink-800 dark:bg-pink-900">
        <div class="flex items-center justify-between px-4 py-4 border-b border-pink-200 dark:border-pink-800">
            <div class="text-lg font-semibold text-pink-600 dark:text-pink-400">ERP</div>
            <button type="button" onclick="toggleTheme()" class="p-2 rounded-lg hover:bg-pink-100 dark:hover:bg-pink-800" aria-label="Toggle theme">
                <svg class="h-5 w-5 hidden dark:block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                <svg class="h-5 w-5 block dark:hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v2.25m6.364.386l-1.59 1.59M21 12h-2.25m-.386 6.364l-1.59-1.59M12 18.75V21m-4.774-4.226l-1.59 1.59M5.25 12H3m4.226-4.774l-1.59-1.59M12 8.25a3.75 3.75 0 100 7.5 3.75 3.75 0 000-7.5z"/></svg>
            </button>
        </div>
        <nav class="p-2 space-y-1">
            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="home">Dashboard</x-nav-link>
            <x-nav-link href="{{ route('docs') }}" :active="request()->routeIs('docs')" icon="book-open">Docs</x-nav-link>
            <x-nav-section label="Items">
                <x-nav-link href="{{ route('items.index') }}" :active="request()->is('items*')" icon="cube">Items</x-nav-link>
                <x-nav-link href="{{ route('categories.index') }}" :active="request()->is('categories*')" icon="tag">Categories</x-nav-link>
            </x-nav-section>
            <x-nav-section label="Inventory">
                <x-nav-link href="{{ route('stock-transactions.index') }}" :active="request()->is('stock-transactions*')" icon="arrows-up-down">Stock Transactions</x-nav-link>
            </x-nav-section>
            <x-nav-section label="People">
                <x-nav-link href="{{ route('contacts.index') }}" :active="request()->is('contacts*')" icon="users">Contacts</x-nav-link>
            </x-nav-section>
            <x-nav-section label="HR">
                <x-nav-link href="{{ route('employees.index') }}" :active="request()->is('employees*')" icon="id">Employees</x-nav-link>
                <x-nav-link href="{{ route('departments.index') }}" :active="request()->is('departments*')" icon="building">Departments</x-nav-link>
                <x-nav-link href="{{ route('attendance.index') }}" :active="request()->is('attendance*')" icon="calendar">Attendance</x-nav-link>
                <x-nav-link href="{{ route('leave-requests.index') }}" :active="request()->is('leave-requests*')" icon="leave">Leave</x-nav-link>
            </x-nav-section>
            <x-nav-link href="{{ route('sales-orders.index') }}" :active="request()->is('sales-orders*')" icon="receipt">Sales</x-nav-link>
            <x-nav-link href="{{ route('purchase-orders.index') }}" :active="request()->is('purchase-orders*')" icon="cart">Purchasing</x-nav-link>
            <x-nav-link href="{{ route('reports.stock-transactions') }}" :active="request()->is('reports*')" icon="chart">Reports</x-nav-link>
            @can('import-export')
                <x-nav-section label="Admin Tools">
                    <x-nav-link href="{{ route('admin.import-export') }}" :active="request()->routeIs('admin.import-export')" icon="arrow-down-tray">Import/Export</x-nav-link>
                    <x-nav-link href="{{ route('admin.audit-logs') }}" :active="request()->routeIs('admin.audit-logs')" icon="shield">Audit Logs</x-nav-link>
                    <x-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users*')" icon="key">Users</x-nav-link>
                </x-nav-section>
            @endcan
        </nav>
    </aside>
    <div class="flex-1 flex flex-col min-h-screen">
        <header class="border-b border-gray-200 bg-white/70 backdrop-blur dark:border-gray-800 dark:bg-gray-900/70">
            <div class="flex items-center justify-between px-6 py-3 gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ config('app.name', 'ERP') }}</p>
                    <h1 class="text-xl font-semibold text-black dark:text-white">{{ $title }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('search') }}" method="GET" class="hidden md:flex items-center gap-2">
                        <x-input name="q" value="{{ request('q') }}" placeholder="Search items/contacts" class="w-64" />
                        <x-button type="submit" variant="ghost">Search</x-button>
                    </form>
                    <div class="relative">
                        <details class="group">
                            <summary class="flex items-center gap-2 cursor-pointer rounded-lg px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800">
                                <span class="text-sm">{{ auth()->user()?->name }}</span>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 9l6 6 6-6"/></svg>
                            </summary>
                            <div class="absolute right-0 mt-2 w-44 rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">
                                <div class="px-3 py-2 text-xs text-gray-500 dark:text-gray-400">Role: {{ auth()->user()?->role }}</div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-800">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </header>
        <main class="flex-1 px-6 py-6">
            <x-toast />
            {{ $slot }}
        </main>
    </div>
</div>
<script>
    function toggleTheme() {
        const root = document.documentElement;
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
</script>
@stack('scripts')
</body>
</html>
