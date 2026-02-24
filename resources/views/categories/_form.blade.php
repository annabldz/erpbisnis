<div class="space-y-4">
    <x-input name="name" label="Name" value="{{ old('name', $category->name ?? '') }}" required />
    <div class="flex items-center gap-2">
        <x-button type="submit">Save</x-button>
        <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline dark:text-gray-300">Cancel</a>
    </div>
</div>


