@extends('layouts.app')

@section('content')
<div class="mb-6">
	<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Purchasing</p>
	<h2 class="text-xl font-semibold">Edit Purchase Order</h2>
</div>

<form method="POST" action="{{ route('purchase-orders.update', $purchaseOrder) }}" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
	@csrf
	@method('PUT')
	<div class="grid gap-4 md:grid-cols-2 mb-4">
		<x-select name="supplier_id" label="Supplier" :error="$errors->first('supplier_id')" required>
			<option value="">Select...</option>
			@foreach($suppliers as $supplier)
				<option value="{{ $supplier->id }}" {{ (int) old('supplier_id', $purchaseOrder->supplier_id) === $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
			@endforeach
		</x-select>
		<x-input type="date" name="date" label="Date" value="{{ old('date', $purchaseOrder->date->format('Y-m-d')) }}" :error="$errors->first('date')" required />
	</div>

	@include('purchase-orders._lines')

	<div class="mt-6 flex items-center gap-3">
		<x-button type="submit">Save</x-button>
		<a href="{{ route('purchase-orders.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 dark:text-gray-200">Cancel</a>
	</div>
</form>
@endsection


