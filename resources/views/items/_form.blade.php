<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <x-input name="name" label="Name" value="{{ old('name', $item->name ?? '') }}" required />
    <x-input name="sku" label="SKU" value="{{ old('sku', $item->sku ?? '') }}" required />

    <x-select name="category_id" label="Category" required>
        <option value="">Select...</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ (int) old('category_id', $item->category_id ?? 0) === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </x-select>

    <x-input name="unit" label="Unit" placeholder="pcs, box, kg" value="{{ old('unit', $item->unit ?? '') }}" />

    <x-input name="price" type="number" step="0.01" label="Price" value="{{ old('price', $item->price ?? 0) }}" required />
    <x-input name="stock_quantity" type="number" min="0" label="Stock Quantity" value="{{ old('stock_quantity', $item->stock_quantity ?? 0) }}" required />

    <x-select name="status" label="Status" class="md:col-span-2" required>
        @foreach(['active','inactive'] as $status)
            <option value="{{ $status }}" {{ old('status', $item->status ?? 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
        @endforeach
    </x-select>

    <div class="md:col-span-2 space-y-1">
        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
        <textarea name="description" rows="3" class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">{{ old('description', $item->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-rose-500">{{ $message }}</p>@enderror
    </div>
</div>
<div class="mt-4 flex items-center gap-2">
    <x-button type="submit">Save</x-button>
    <a href="{{ route('items.index') }}" class="text-sm text-gray-600 hover:underline dark:text-gray-300">Cancel</a>
</div>


