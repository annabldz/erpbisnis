<div class="grid gap-4 md:grid-cols-2">
	<x-input name="name" label="Name" value="{{ old('name', $employee->name ?? '') }}" :error="$errors->first('name')" required />
	<x-input type="email" name="email" label="Email" value="{{ old('email', $employee->email ?? '') }}" :error="$errors->first('email')" />
	<x-input name="phone" label="Phone" value="{{ old('phone', $employee->phone ?? '') }}" :error="$errors->first('phone')" />
	<x-select name="department_id" label="Department" :error="$errors->first('department_id')">
		<option value="">None</option>
		@foreach($departments as $department)
			<option value="{{ $department->id }}" {{ (int) old('department_id', $employee->department_id ?? 0) === $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
		@endforeach
	</x-select>
	<x-input name="position" label="Position" value="{{ old('position', $employee->position ?? '') }}" :error="$errors->first('position')" />
	<div class="grid gap-4 sm:grid-cols-3 md:col-span-2">
		<x-input type="date" name="hire_date" label="Hire Date" value="{{ old('hire_date', optional($employee->hire_date ?? null)?->format('Y-m-d')) }}" :error="$errors->first('hire_date')" />
		<x-input type="number" step="0.01" name="salary" label="Salary" min="0" value="{{ old('salary', $employee->salary ?? 0) }}" :error="$errors->first('salary')" required />
		<x-select name="status" label="Status" :error="$errors->first('status')" required>
			@foreach(['active','inactive'] as $status)
				<option value="{{ $status }}" {{ old('status', $employee->status ?? 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
			@endforeach
		</x-select>
	</div>
</div>
<div class="mt-6 flex items-center gap-3">
	<x-button type="submit">Save</x-button>
	<a href="{{ route('employees.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 dark:text-gray-200">Cancel</a>
</div>


