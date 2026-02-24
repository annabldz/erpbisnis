@props(['label', 'value', 'icon' => null])
<div class="rounded-2xl border border-gray-200 bg-white px-4 py-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</div>
            <div class="mt-1 text-2xl font-semibold">{{ $value }}</div>
        </div>
        @if($icon)
            <div class="rounded-lg bg-pink-50 p-3 text-pink-600 dark:bg-pink-900/40 dark:text-indigo-100">
                <x-icon :name="$icon" class="h-6 w-6" />
            </div>
        @endif
    </div>
</div>


