<x-guest-layout title="Login">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            @error('email')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
            <input type="password" name="password" required class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            @error('password')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-pink-600 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900">
            Remember me
        </label>
        <x-button type="submit" class="w-full justify-center">Login</x-button>
        <p class="text-center text-sm text-gray-600 dark:text-gray-300">No account? <a href="{{ route('register') }}" class="text-pink-600 hover:underline">Register</a></p>
    </form>
</x-guest-layout>


