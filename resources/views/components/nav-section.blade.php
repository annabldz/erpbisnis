@props(['label'])
<div class="space-y-1">
    <div class="px-3 pt-3 text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</div>
    <div class="space-y-1">
        {{ $slot }}
    </div>
</div>


