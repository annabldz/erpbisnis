@php
$existing = isset($purchaseOrder) ? $purchaseOrder->lines : collect();
$rows = max(5, $existing->count());
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm dark:border-gray-800">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Item</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Qty</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Cost</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-800 dark:bg-gray-950">
                @for($i = 0; $i < $rows; $i++)
                    @php $line = $existing[$i] ?? null; @endphp
                    <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/30">
                        <td class="px-4 py-3">
                            <x-select name="items[]" class="w-full">
                                <option value="">Select...</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ (int) old('items.' . $i, $line->item_id ?? 0) === $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->sku }})</option>
                                @endforeach
                            </x-select>
                        </td>
                        <td class="px-4 py-3">
                            <x-input type="number" name="qty[]" min="1" value="{{ old('qty.' . $i, $line->qty ?? '') }}" class="w-28" />
                        </td>
                        <td class="px-4 py-3">
                            <x-input type="number" step="0.01" name="cost[]" min="0" value="{{ old('cost.' . $i, $line->cost ?? '') }}" class="w-32" />
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold">{{ $line?->line_total }}</td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>


