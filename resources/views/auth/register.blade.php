<x-guest-layout title="Register">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            @error('name')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            @error('email')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
            <input type="password" name="password" required class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            @error('password')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
        </div>
        <x-button type="submit" class="w-full justify-center">Register</x-button>
        <p class="text-center text-sm text-gray-600 dark:text-gray-300">Already have an account? <a href="{{ route('login') }}" class="text-pink-600 hover:underline">Login</a></p>
    </form>
</x-guest-layout>


