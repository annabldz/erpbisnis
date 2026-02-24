@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Sales</p>
		<h2 class="text-xl font-semibold">Sales Orders</h2>
	</div>
	<div class="flex items-center gap-2">
		@can('import-export')
			<form method="POST" action="{{ route('admin.export', ['entity' => 'sales-orders']) }}" class="flex gap-2">
				@csrf
				<input type="hidden" name="customer_id" value="{{ $customerId }}">
				<input type="hidden" name="status" value="{{ $status }}">
				<input type="hidden" name="from" value="{{ $from }}">
				<input type="hidden" name="to" value="{{ $to }}">
				<input type="hidden" name="format" value="excel">
				<x-button type="submit" variant="ghost">Export Excel</x-button>
				<x-button type="submit" variant="secondary" onclick="this.form.format.value='pdf'">Export PDF</x-button>
			</form>
		@endcan
		<a href="{{ route('sales-orders.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Sales Order</a>
	</div>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('sales-orders.index') }}">
	<x-select name="customer_id" label="Customer" class="w-64">
		<option value="">All</option>
		@foreach($customers as $customer)
			<option value="{{ $customer->id }}" {{ (int) $customerId === $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
		@endforeach
	</x-select>
	<x-select name="status" label="Status" class="w-40">
		<option value="">All</option>
		@foreach(['draft','confirmed'] as $s)
			<option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
		@endforeach
	</x-select>
	<x-input type="date" name="from" label="From" value="{{ $from }}" class="w-44" />
	<x-input type="date" name="to" label="To" value="{{ $to }}" class="w-44" />
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Order No', 'Date', 'Customer', 'Status', 'Total', 'Actions']">
	@forelse($orders as $order)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm font-semibold">{{ $order->order_no }}</td>
			<td class="px-4 py-3 text-sm">{{ $order->date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $order->customer?->name }}</td>
			<td class="px-4 py-3 text-sm"><x-badge variant="{{ $order->status === 'confirmed' ? 'success' : 'muted' }}">{{ ucfirst($order->status) }}</x-badge></td>
			<td class="px-4 py-3 text-sm">{{ number_format($order->total, 2) }}</td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('sales-orders.show', $order) }}" class="text-pink-600 hover:underline">View</a>
				@if($order->status === 'draft')
					<a href="{{ route('sales-orders.edit', $order) }}" class="text-gray-700 hover:underline dark:text-gray-200">Edit</a>
					<form action="{{ route('sales-orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Delete this order?')">
						@csrf
						@method('DELETE')
						<button type="submit" class="text-rose-600 hover:underline">Delete</button>
					</form>
					<form action="{{ route('sales-orders.confirm', $order) }}" method="POST" class="inline">
						@csrf
						<button type="submit" class="text-emerald-600 hover:underline">Confirm</button>
					</form>
				@endif
			</td>
		</tr>
	@empty
		<tr><td colspan="6" class="px-4 py-4 text-center text-sm">No sales orders found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection


