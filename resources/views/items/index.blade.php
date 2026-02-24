@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Inventory</p>
        <h2 class="text-xl font-semibold">Items</h2>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Item</a>
    </div>
</div>

<x-toast />

<div class="flex flex-wrap items-center gap-3 mb-4">
    <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap items-end gap-3">
        <x-input name="q" label="Search" value="{{ $search }}" placeholder="Name or SKU" class="w-64" />
        <x-select name="category_id" label="Category" class="w-48">
            <option value="">All</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (int) $categoryId === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </x-select>
        @if(auth()->user()?->isSuperadmin())
            <x-select name="scope" label="Scope" class="w-40">
                <option value="">Active</option>
                <option value="all" {{ $scope === 'all' ? 'selected' : '' }}>All</option>
                <option value="deleted" {{ $scope === 'deleted' ? 'selected' : '' }}>Deleted</option>
            </x-select>
        @endif
        <x-button type="submit" variant="ghost">Apply</x-button>
    </form>
</div>

<x-table :headers="['Name', 'SKU', 'Category', 'Stock', 'Status', 'Actions']">
    @forelse($items as $item)
        <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
            <td class="px-4 py-3 text-sm font-semibold">{{ $item->name }}</td>
            <td class="px-4 py-3 text-sm">{{ $item->sku }}</td>
            <td class="px-4 py-3 text-sm">{{ $item->category?->name }}</td>
            <td class="px-4 py-3 text-sm">{{ $item->stock_quantity }}</td>
            <td class="px-4 py-3 text-sm">
                <x-badge variant="{{ $item->status === 'active' ? 'success' : 'muted' }}">{{ ucfirst($item->status) }}</x-badge>
                @if($item->trashed())
                    <x-badge variant="warning" class="ml-1">Deleted</x-badge>
                @endif
            </td>
            <td class="px-4 py-3 text-sm text-right space-x-2">
                <a href="{{ route('items.show', $item) }}" class="text-pink-600 hover:underline">View</a>
                @if(!$item->trashed())
                    <a href="{{ route('items.edit', $item) }}" class="text-gray-700 hover:underline dark:text-gray-200">Edit</a>
                    @can('admin-or-superadmin')
                        <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Soft delete this item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                    @endcan
                @else
                    @can('restore-force')
                        <form action="{{ route('items.restore', $item->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-emerald-600 hover:underline">Restore</button>
                        </form>
                        <form action="{{ route('items.force-delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Force Delete</button>
                        </form>
                    @endcan
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-4 py-4 text-center text-sm">No items found</td></tr>
    @endforelse
</x-table>

<div class="mt-4">{{ $items->links() }}</div>
@endsection


