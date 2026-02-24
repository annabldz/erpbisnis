<div class="grid gap-4 md:grid-cols-2">
	<x-select name="employee_id" label="Employee" :error="$errors->first('employee_id')" required>
		<option value="">Select...</option>
		@foreach($employees as $emp)
			<option value="{{ $emp->id }}" {{ (int) old('employee_id', $leaveRequest->employee_id ?? 0) === $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
		@endforeach
	</x-select>
	<div class="grid gap-4 sm:grid-cols-2 md:col-span-2">
		<x-input type="date" name="from_date" label="From" value="{{ old('from_date', optional($leaveRequest->from_date ?? now())->format('Y-m-d')) }}" :error="$errors->first('from_date')" required />
		<x-input type="date" name="to_date" label="To" value="{{ old('to_date', optional($leaveRequest->to_date ?? now())->format('Y-m-d')) }}" :error="$errors->first('to_date')" required />
	</div>
	<x-input name="reason" label="Reason" placeholder="Optional" value="{{ old('reason', $leaveRequest->reason ?? '') }}" :error="$errors->first('reason')" class="md:col-span-2" />
	@if(request()->user()?->isAdmin())
		<x-select name="status" label="Status" :error="$errors->first('status')" class="md:w-56">
			@foreach(['pending','approved','rejected'] as $status)
				<option value="{{ $status }}" {{ old('status', $leaveRequest->status ?? 'pending') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
			@endforeach
		</x-select>
	@endif
</div>
<div class="mt-6 flex items-center gap-3">
	<x-button type="submit">Save</x-button>
	<a href="{{ route('leave-requests.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 dark:text-gray-200">Cancel</a>
</div>


