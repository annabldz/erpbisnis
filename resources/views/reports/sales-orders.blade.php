@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center justify-between">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Reports</p>
		<h2 class="text-xl font-semibold">Sales Orders</h2>
	</div>
	@can('import-export')
		<form method="POST" action="{{ route('admin.export', ['entity' => 'sales-orders']) }}" class="flex gap-2">
			@csrf
			<input type="hidden" name="customer_id" value="{{ $customerId }}">
			<input type="hidden" name="status" value="{{ $status }}">
			<input type="hidden" name="from" value="{{ $from }}">
			<input type="hidden" name="to" value="{{ $to }}">
			<input type="hidden" name="format" value="excel">
			<x-button type="submit" variant="primary">Export Excel</x-button>
			<x-button type="submit" variant="ghost" onclick="this.form.format.value='pdf'">Export PDF</x-button>
		</form>
	@endcan
</div>

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('reports.sales-orders') }}">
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

<x-table :headers="['Order No', 'Date', 'Customer', 'Status', 'Total']">
	@forelse($orders as $order)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm font-semibold">{{ $order->order_no }}</td>
			<td class="px-4 py-3 text-sm">{{ $order->date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $order->customer?->name }}</td>
			<td class="px-4 py-3 text-sm"><x-badge variant="{{ $order->status === 'confirmed' ? 'success' : 'muted' }}">{{ ucfirst($order->status) }}</x-badge></td>
			<td class="px-4 py-3 text-sm">{{ number_format($order->total, 2) }}</td>
		</tr>
	@empty
		<tr><td colspan="5" class="px-4 py-4 text-center text-sm">No orders found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection


