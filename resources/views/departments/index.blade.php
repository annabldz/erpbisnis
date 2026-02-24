@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
		<h2 class="text-xl font-semibold">Departments</h2>
	</div>
	<a href="{{ route('departments.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Department</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('departments.index') }}">
	<x-input name="q" label="Search" value="{{ $search }}" placeholder="Name" class="w-64" />
	<x-button type="submit" variant="ghost">Search</x-button>
</form>

<x-table :headers="['Name', 'Actions']">
	@forelse($departments as $department)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm font-semibold">{{ $department->name }}</td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('departments.edit', $department) }}" class="text-pink-600 hover:underline">Edit</a>
				<form action="{{ route('departments.destroy', $department) }}" method="POST" class="inline" onsubmit="return confirm('Delete this department?')">
					@csrf
					@method('DELETE')
					<button type="submit" class="text-rose-600 hover:underline">Delete</button>
				</form>
			</td>
		</tr>
	@empty
		<tr><td colspan="2" class="px-4 py-4 text-center text-sm">No departments found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $departments->links() }}</div>
@endsection


