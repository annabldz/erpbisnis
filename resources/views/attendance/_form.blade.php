<div class="grid gap-4 md:grid-cols-2">
	<x-select name="employee_id" label="Employee" :error="$errors->first('employee_id')" required>
		<option value="">Select...</option>
		@foreach($employees as $emp)
			<option value="{{ $emp->id }}" {{ (int) old('employee_id', $record->employee_id ?? 0) === $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
		@endforeach
	</x-select>
	<div class="grid gap-4 sm:grid-cols-2 md:col-span-2">
		<x-input type="date" name="date" label="Date" value="{{ old('date', optional($record->date ?? now())->format('Y-m-d')) }}" :error="$errors->first('date')" required />
		<x-select name="status" label="Status" :error="$errors->first('status')" required>
			@foreach(['present','absent','leave'] as $status)
				<option value="{{ $status }}" {{ old('status', $record->status ?? 'present') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
			@endforeach
		</x-select>
	</div>
	<x-input name="note" label="Note" placeholder="Optional" value="{{ old('note', $record->note ?? '') }}" :error="$errors->first('note')" class="md:col-span-2" />
</div>
<div class="mt-6 flex items-center gap-3">
	<x-button type="submit">Save</x-button>
	<a href="{{ route('attendance.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 dark:text-gray-200">Cancel</a>
</div>


