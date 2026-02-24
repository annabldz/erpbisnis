<div class="grid gap-4 md:grid-cols-2">
	<x-select name="item_id" label="Item" :error="$errors->first('item_id')" required>
		<option value="">Select...</option>
		@foreach($items as $item)
			<option value="{{ $item->id }}" {{ (int) old('item_id', $transaction->item_id ?? 0) === $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->sku }})</option>
		@endforeach
	</x-select>
	<div class="grid gap-4 sm:grid-cols-3 sm:col-span-2">
		<x-select name="type" label="Type" :error="$errors->first('type')" required>
			@foreach(['stock_in' => 'Stock In', 'stock_out' => 'Stock Out'] as $value => $label)
				<option value="{{ $value }}" {{ old('type', $transaction->type ?? 'stock_in') === $value ? 'selected' : '' }}>{{ $label }}</option>
			@endforeach
		</x-select>
		<x-input type="date" name="date" label="Date" value="{{ old('date', optional($transaction->date ?? now())->format('Y-m-d')) }}" :error="$errors->first('date')" required />
		<x-input type="number" name="qty" label="Quantity" min="1" value="{{ old('qty', $transaction->qty ?? 1) }}" :error="$errors->first('qty')" required />
	</div>
	<x-input name="note" label="Note" placeholder="Optional" value="{{ old('note', $transaction->note ?? '') }}" :error="$errors->first('note')" class="md:col-span-2" />
</div>
<div class="mt-6 flex items-center gap-3">
	<x-button type="submit">Save</x-button>
	<a href="{{ route('stock-transactions.index') }}" class="text-sm font-semibold text-gray-600 hover:text-pink-600 dark:text-gray-200">Cancel</a>
</div>


