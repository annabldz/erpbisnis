@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Items</p>
        <h2 class="text-xl font-semibold">Categories</h2>
    </div>
    <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Category</a>
</div>

<x-toast />

<div class="flex flex-wrap items-end gap-3 mb-4">
    <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-end gap-3">
        <x-input name="q" label="Search" value="{{ $search }}" placeholder="Category name" class="w-64" />
        @if(auth()->user()?->isSuperadmin())
            <x-select name="scope" label="Scope" class="w-40">
                <option value="">Active</option>
                <option value="all" {{ ($scope ?? '') === 'all' ? 'selected' : '' }}>All</option>
                <option value="deleted" {{ ($scope ?? '') === 'deleted' ? 'selected' : '' }}>Deleted</option>
            </x-select>
        @endif
        <x-button type="submit" variant="ghost">Apply</x-button>
    </form>
</div>

<x-table :headers="['Name', 'Actions']">
    @forelse($categories as $category)
        <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
            <td class="px-4 py-3 text-sm font-semibold">{{ $category->name }} @if($category->trashed()) <x-badge variant="warning" class="ml-2">Deleted</x-badge> @endif</td>
            <td class="px-4 py-3 text-sm text-right space-x-2">
                @if(!$category->trashed())
                    <a href="{{ route('categories.edit', $category) }}" class="text-gray-700 hover:underline dark:text-gray-200">Edit</a>
                    @can('admin-or-superadmin')
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Soft delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                    @endcan
                @else
                    @can('restore-force')
                        <form action="{{ route('categories.restore', $category->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-emerald-600 hover:underline">Restore</button>
                        </form>
                        <form action="{{ route('categories.force-delete', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Force Delete</button>
                        </form>
                    @endcan
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="2" class="px-4 py-4 text-center text-sm">No categories found</td></tr>
    @endforelse
</x-table>

<div class="mt-4">{{ $categories->links() }}</div>
@endsection


