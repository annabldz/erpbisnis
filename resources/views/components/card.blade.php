@props(['title' => null, 'actions' => null])
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    @if($title || $actions)
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $title }}</h2>
            {{ $actions }}
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>


