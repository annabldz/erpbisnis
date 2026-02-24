@props(['title' => 'Sign In'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ config('app.name', 'ERP') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        const storedTheme = localStorage.getItem('theme');
        if (storedTheme === 'dark') document.documentElement.classList.add('dark');
    </script>
</head>
<body class="h-full bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="absolute top-4 right-4">
        <button type="button" onclick="toggleTheme()" class="rounded-lg border border-gray-200 bg-white/70 px-3 py-2 text-sm shadow-sm hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-800">
            <span class="dark:hidden">☾ Dark</span>
            <span class="hidden dark:inline">☀ Light</span>
        </button>
    </div>
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500 dark:text-gray-400">{{ config('app.name', 'ERP') }}</p>
            <h1 class="mt-2 text-2xl font-semibold">{{ $title }}</h1>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg backdrop-blur dark:border-gray-800 dark:bg-gray-900/70">
            {{ $slot }}
        </div>
    </div>
</div>
<script>
    function toggleTheme() {
        const root = document.documentElement;
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
</script>
</body>
</html>


