@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Purchasing</p>
        <h2 class="text-xl font-semibold">Purchase Order {{ $purchaseOrder->po_no }}</h2>
    </div>
    <a href="{{ route('purchase-orders.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 shadow-sm hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100">Back</a>
</div>

<x-card>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Supplier</p>
            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $purchaseOrder->supplier?->name }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Date</p>
            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $purchaseOrder->date->format('Y-m-d') }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</p>
            <x-badge variant="{{ $purchaseOrder->status === 'received' ? 'success' : 'muted' }}">{{ ucfirst($purchaseOrder->status) }}</x-badge>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Total</p>
            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ number_format($purchaseOrder->total, 2) }}</p>
        </div>
    </div>
</x-card>

<div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 shadow-sm dark:border-gray-800">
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
                @foreach($purchaseOrder->lines as $line)
                    <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/30">
                        <td class="px-4 py-3 text-sm">{{ $line->item?->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $line->qty }}</td>
                        <td class="px-4 py-3 text-sm">{{ number_format($line->cost, 2) }}</td>
                        <td class="px-4 py-3 text-sm font-semibold">{{ number_format($line->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection


