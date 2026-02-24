@props(['href', 'active' => false, 'icon' => null])

<a href="{{ $href }}"
   class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition
   {{ $active 
        ? 'bg-pink-50 !text-black' 
        : '!text-black hover:bg-pink-100' }}">

    @if($icon)
        <x-icon :name="$icon" class="h-4 w-4 !text-black" />
    @endif

    <span class="!text-black">
        {{ $slot }}
    </span>
</a>