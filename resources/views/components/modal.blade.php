@props(['title' => null])
<div x-data="{ open: false }" @keydown.escape.window="open=false" class="relative">
    <span @click="open=true">{{ $trigger ?? '' }}</span>
    <div x-cloak x-show="open" class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
        <div @click.away="open=false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-700 dark:bg-gray-900">
            @if($title)
                <h3 class="text-lg font-semibold mb-3">{{ $title }}</h3>
            @endif
            {{ $slot }}
            <div class="mt-4 flex justify-end gap-2">
                <x-button variant="ghost" @click="open=false">Cancel</x-button>
                {{ $actions ?? '' }}
            </div>
        </div>
    </div>
</div>


