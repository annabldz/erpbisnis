@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center justify-between">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Reports</p>
		<h2 class="text-xl font-semibold">Stock Transactions</h2>
	</div>
	@can('import-export')
		<form method="POST" action="{{ route('admin.export', ['entity' => 'stock-transactions']) }}" class="flex gap-2">
			@csrf
			<input type="hidden" name="item_id" value="{{ $itemId }}">
			<input type="hidden" name="from" value="{{ $from }}">
			<input type="hidden" name="to" value="{{ $to }}">
			<input type="hidden" name="format" value="excel">
			<x-button type="submit" variant="primary">Export Excel</x-button>
			<x-button type="submit" variant="ghost" onclick="this.form.format.value='pdf'">Export PDF</x-button>
		</form>
	@endcan
</div>

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('reports.stock-transactions') }}">
	<x-select name="item_id" label="Item" class="w-64">
		<option value="">All</option>
		@foreach($items as $item)
			<option value="{{ $item->id }}" {{ (int) $itemId === $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
		@endforeach
	</x-select>
	<x-input type="date" name="from" label="From" value="{{ $from }}" class="w-44" />
	<x-input type="date" name="to" label="To" value="{{ $to }}" class="w-44" />
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Date', 'Item', 'Type', 'Qty', 'Note']">
	@forelse($transactions as $tx)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm">{{ $tx->date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $tx->item?->name }}</td>
			<td class="px-4 py-3 text-sm font-semibold">{{ str_replace('_', ' ', ucfirst($tx->type)) }}</td>
			<td class="px-4 py-3 text-sm">{{ $tx->qty }}</td>
			<td class="px-4 py-3 text-sm">{{ $tx->note }}</td>
		</tr>
	@empty
		<tr><td colspan="5" class="px-4 py-4 text-center text-sm">No transactions found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $transactions->links() }}</div>
@endsection


