@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
	<div>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Inventory</p>
		<h2 class="text-xl font-semibold">Stock Transactions</h2>
	</div>
	<a href="{{ route('stock-transactions.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">Add Transaction</a>
</div>

<x-toast />

<form class="flex flex-wrap items-end gap-3 mb-4" method="GET" action="{{ route('stock-transactions.index') }}">
	<x-select name="item_id" label="Item" class="w-64">
		<option value="">All</option>
		@foreach($items as $item)
			<option value="{{ $item->id }}" {{ (int) $itemId === $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->sku }})</option>
		@endforeach
	</x-select>
	<x-input type="date" name="from" label="From" value="{{ $from }}" class="w-44" />
	<x-input type="date" name="to" label="To" value="{{ $to }}" class="w-44" />
	<x-button type="submit" variant="ghost">Filter</x-button>
</form>

<x-table :headers="['Date', 'Item', 'Type', 'Qty', 'Note', 'Actions']">
	@forelse($transactions as $transaction)
		<tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
			<td class="px-4 py-3 text-sm">{{ $transaction->date->format('Y-m-d') }}</td>
			<td class="px-4 py-3 text-sm">{{ $transaction->item?->name }}</td>
			<td class="px-4 py-3 text-sm font-semibold">{{ str_replace('_', ' ', ucfirst($transaction->type)) }}</td>
			<td class="px-4 py-3 text-sm">{{ $transaction->qty }}</td>
			<td class="px-4 py-3 text-sm">{{ $transaction->note }}</td>
			<td class="px-4 py-3 text-sm text-right space-x-2">
				<a href="{{ route('stock-transactions.edit', $transaction) }}" class="text-pink-600 hover:underline">Edit</a>
				<form action="{{ route('stock-transactions.destroy', $transaction) }}" method="POST" class="inline" onsubmit="return confirm('Delete this transaction?')">
					@csrf
					@method('DELETE')
					<button type="submit" class="text-rose-600 hover:underline">Delete</button>
				</form>
			</td>
		</tr>
	@empty
		<tr><td colspan="6" class="px-4 py-4 text-center text-sm">No transactions found</td></tr>
	@endforelse
</x-table>

<div class="mt-4">{{ $transactions->links() }}</div>
@endsection


