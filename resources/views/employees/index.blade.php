@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
		<h2 class="text-xl font-semibold">Employees</h2>
	</div>
	<a href="{{ route('employees.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Employee</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('employees.index') }}">
	<x-input name="q" label="Search" value="{{ $search }}" placeholder="Name, email, phone" class="w-72" />
	<x-select name="department_id" label="Department" class="w-56">
		<option value="">All</option>
		@foreach($departments as $department)
			<option value="{{ $department->id }}" {{ (int) $departmentId === $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
		@endforeach
	</x-select>
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Name', 'Department', 'Email', 'Phone', 'Status', 'Actions']">
	@forelse($employees as $employee)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm font-semibold">{{ $employee->name }}</td>
			<td class="px-4 py-3 text-sm">{{ $employee->department?->name }}</td>
			<td class="px-4 py-3 text-sm">{{ $employee->email }}</td>
			<td class="px-4 py-3 text-sm">{{ $employee->phone }}</td>
			<td class="px-4 py-3 text-sm"><x-badge variant="{{ $employee->status === 'active' ? 'success' : 'muted' }}">{{ ucfirst($employee->status) }}</x-badge></td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('employees.edit', $employee) }}" class="text-pink-600 hover:underline">Edit</a>
				<form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('Delete this employee?')">
					@csrf
					@method('DELETE')
					<button type="submit" class="text-rose-600 hover:underline">Delete</button>
				</form>
			</td>
		</tr>
	@empty
		<tr><td colspan="6" class="px-4 py-4 text-center text-sm">No employees found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $employees->links() }}</div>
@endsection


