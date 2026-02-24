@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
        <h2 class="text-xl font-semibold">Contacts</h2>
    </div>
    <a href="{{ route('contacts.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Contact</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('contacts.index') }}">
    <x-input name="q" label="Search" class="w-64" value="{{ $search }}" placeholder="Name / email / phone" />
    <x-select name="type" label="Type" class="w-40">
        <option value="">All Types</option>
        <option value="customer" {{ $type === 'customer' ? 'selected' : '' }}>Customers</option>
        <option value="supplier" {{ $type === 'supplier' ? 'selected' : '' }}>Suppliers</option>
    </x-select>
    @if(auth()->user()?->isSuperadmin())
        <x-select name="scope" label="Scope" class="w-40">
            <option value="">Active</option>
            <option value="all" {{ ($scope ?? '') === 'all' ? 'selected' : '' }}>All</option>
            <option value="deleted" {{ ($scope ?? '') === 'deleted' ? 'selected' : '' }}>Deleted</option>
        </x-select>
    @endif
    <x-button type="submit" variant="ghost">Apply</x-button>
</form>

<x-table :headers="['Name', 'Type', 'Email', 'Phone', 'Status', 'Actions']">
    @forelse($contacts as $contact)
        <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
            <td class="px-4 py-3 text-sm font-semibold">{{ $contact->name }}</td>
            <td class="px-4 py-3 text-sm">{{ ucfirst($contact->type) }}</td>
            <td class="px-4 py-3 text-sm">{{ $contact->email }}</td>
            <td class="px-4 py-3 text-sm">{{ $contact->phone }}</td>
            <td class="px-4 py-3 text-sm">
                <x-badge variant="{{ $contact->status === 'active' ? 'success' : 'muted' }}">{{ ucfirst($contact->status) }}</x-badge>
                @if($contact->trashed())
                    <x-badge variant="warning" class="ml-1">Deleted</x-badge>
                @endif
            </td>
            <td class="px-4 py-3 text-sm text-right space-x-2">
                @if(!$contact->trashed())
                    <a href="{{ route('contacts.edit', $contact) }}" class="text-gray-700 hover:underline dark:text-gray-200">Edit</a>
                    @can('admin-or-superadmin')
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Soft delete this contact?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                    @endcan
                @else
                    @can('restore-force')
                        <form action="{{ route('contacts.restore', $contact->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-emerald-600 hover:underline">Restore</button>
                        </form>
                        <form action="{{ route('contacts.force-delete', $contact->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this contact?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Force Delete</button>
                        </form>
                    @endcan
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-4 py-4 text-center text-sm">No contacts found</td></tr>
    @endforelse
</x-table>

<div class="mt-4">{{ $contacts->links() }}</div>
@endsection


