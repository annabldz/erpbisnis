@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
		<h2 class="text-xl font-semibold">Leave Requests</h2>
	</div>
	<a href="{{ route('leave-requests.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Leave Request</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('leave-requests.index') }}">
	<x-select name="employee_id" label="Employee" class="w-64">
		<option value="">All</option>
		@foreach($employees as $emp)
			<option value="{{ $emp->id }}" {{ (int) $employeeId === $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
		@endforeach
	</x-select>
	<x-select name="status" label="Status" class="w-44">
		<option value="">All</option>
		@foreach(['pending','approved','rejected'] as $s)
			<option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
		@endforeach
	</x-select>
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Employee', 'From', 'To', 'Status', 'Reason', 'Actions']">
	@forelse($requests as $req)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm">{{ $req->employee?->name }}</td>
			<td class="px-4 py-3 text-sm">{{ $req->from_date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $req->to_date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm"><x-badge variant="{{ $req->status === 'approved' ? 'success' : ($req->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($req->status) }}</x-badge></td>
			<td class="px-4 py-3 text-sm">{{ $req->reason }}</td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('leave-requests.edit', $req) }}" class="text-pink-600 hover:underline">Edit</a>
				@if(auth()->user()?->isAdmin())
					<form action="{{ route('leave-requests.approve', $req) }}" method="POST" class="inline">
						@csrf
						<button class="text-emerald-600 hover:underline" type="submit">Approve</button>
					</form>
					<form action="{{ route('leave-requests.reject', $req) }}" method="POST" class="inline">
						@csrf
						<button class="text-rose-600 hover:underline" type="submit">Reject</button>
					</form>
				@endif
				<form action="{{ route('leave-requests.destroy', $req) }}" method="POST" class="inline" onsubmit="return confirm('Delete this request?')">
					@csrf
					@method('DELETE')
					<button class="text-rose-600 hover:underline" type="submit">Delete</button>
				</form>
			</td>
		</tr>
	@empty
		<tr><td colspan="6" class="px-4 py-4 text-center text-sm">No leave requests found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $requests->links() }}</div>
@endsection


