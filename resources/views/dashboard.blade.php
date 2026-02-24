@extends('layouts.app')

@section('content')
<div class="mb-8">
	<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Overview</p>
	<h1 class="text-2xl font-semibold text-gray-900 dark:text-black-50">Dashboard</h1>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-8">
	<x-stat-card label="Total Items" :value="$totalItems" icon="archive-box" />
	<x-stat-card label="Customers" :value="$totalCustomers" icon="user-group" />
	<x-stat-card label="Employees" :value="$totalEmployees" icon="id" />
	<x-stat-card label="Sales This Month" :value="number_format($salesThisMonth, 2)" icon="banknotes">
		<div class="text-xs text-gray-500 dark:text-gray-400">Purchases: {{ number_format($purchasesThisMonth, 2) }}</div>
	</x-stat-card>
</div>

<div class="grid gap-6 lg:grid-cols-3 mb-8">
	<x-card title="Sales vs Purchases (Last 6 Months)" class="lg:col-span-2">
		<canvas id="salesPurchasesChart" class="w-full h-64"></canvas>
	</x-card>
	<x-card title="Low Stock (Top 5)">
		<canvas id="lowStockChart" class="w-full h-64"></canvas>
	</x-card>
</div>

<x-card title="Quick Links">
	<div class="flex flex-wrap gap-3">
		<a href="{{ route('items.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100 dark:hover:border-pink-400">Items</a>
		<a href="{{ route('stock-transactions.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100 dark:hover:border-pink-400">Stock</a>
		<a href="{{ route('sales-orders.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100 dark:hover:border-pink-400">Sales Orders</a>
		<a href="{{ route('purchase-orders.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100 dark:hover:border-pink-400">Purchase Orders</a>
		<a href="{{ route('employees.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:border-pink-500 hover:text-pink-600 dark:border-gray-800 dark:text-gray-100 dark:hover:border-pink-400">Employees</a>
	</div>
</x-card>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
	const monthLabels = @json($monthLabels);
	const salesSeries = @json($salesSeries);
	const purchaseSeries = @json($purchaseSeries);
	const lowStockLabels = @json($lowStockItems->pluck('name'));
	const lowStockValues = @json($lowStockItems->pluck('stock_quantity'));

	const chartText = getComputedStyle(document.documentElement).classList.contains('dark') ? '#e5e7eb' : '#111827';
	const gridColor = getComputedStyle(document.documentElement).classList.contains('dark') ? '#1f2937' : '#e5e7eb';

	const ctxSales = document.getElementById('salesPurchasesChart').getContext('2d');
	new Chart(ctxSales, {
		type: 'bar',
		data: {
			labels: monthLabels,
			datasets: [
				{
					label: 'Sales',
					data: salesSeries,
					backgroundColor: 'rgba(79, 70, 229, 0.8)',
				},
				{
					label: 'Purchases',
					data: purchaseSeries,
					backgroundColor: 'rgba(16, 185, 129, 0.7)',
				},
			],
		},
		options: {
			responsive: true,
			scales: {
				x: { ticks: { color: chartText }, grid: { color: gridColor } },
				y: { ticks: { color: chartText }, grid: { color: gridColor }, beginAtZero: true },
			},
			plugins: {
				legend: { labels: { color: chartText } },
				tooltip: { callbacks: { label: ctx => `${ctx.dataset.label}: ${Number(ctx.parsed.y).toLocaleString()}` } },
			},
		},
	});

	const ctxLow = document.getElementById('lowStockChart').getContext('2d');
	new Chart(ctxLow, {
		type: 'bar',
		data: {
			labels: lowStockLabels,
			datasets: [{
				label: 'Qty',
				data: lowStockValues,
				backgroundColor: 'rgba(239, 68, 68, 0.8)',
			}],
		},
		options: {
			indexAxis: 'y',
			scales: {
				x: { ticks: { color: chartText }, grid: { color: gridColor }, beginAtZero: true },
				y: { ticks: { color: chartText }, grid: { color: gridColor } },
			},
			plugins: {
				legend: { display: false },
				tooltip: { callbacks: { label: ctx => `Qty: ${ctx.parsed.x}` } },
			},
		},
	});
</script>
@endpush


