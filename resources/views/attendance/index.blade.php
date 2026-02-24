@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
		<h2 class="text-xl font-semibold">Attendance</h2>
	</div>
	<a href="{{ route('attendance.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Attendance</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('attendance.index') }}">
	<x-select name="employee_id" label="Employee" class="w-64">
		<option value="">All</option>
		@foreach($employees as $emp)
			<option value="{{ $emp->id }}" {{ (int) $employeeId === $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
		@endforeach
	</x-select>
	<x-input type="date" name="from" label="From" value="{{ $from }}" class="w-44" />
	<x-input type="date" name="to" label="To" value="{{ $to }}" class="w-44" />
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Date', 'Employee', 'Status', 'Note', 'Actions']">
	@forelse($records as $record)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm">{{ $record->date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $record->employee?->name }}</td>
			<td class="px-4 py-3 text-sm"><x-badge variant="{{ $record->status === 'present' ? 'success' : 'muted' }}">{{ ucfirst($record->status) }}</x-badge></td>
			<td class="px-4 py-3 text-sm">{{ $record->note }}</td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('attendance.edit', $record) }}" class="text-pink-600 hover:underline">Edit</a>
				<form action="{{ route('attendance.destroy', $record) }}" method="POST" class="inline" onsubmit="return confirm('Delete this record?')">
					@csrf
					@method('DELETE')
					<button type="submit" class="text-rose-600 hover:underline">Delete</button>
				</form>
			</td>
		</tr>
	@empty
		<tr><td colspan="5" class="px-4 py-4 text-center text-sm">No attendance records</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $records->links() }}</div>
@endsection


