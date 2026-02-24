@extends('layouts.app')

@section('content')
<div class="mb-6">
	<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Global</p>
	<h2 class="text-xl font-semibold">Search</h2>
</div>

<form class="flex flex-wrap items-end gap-3 mb-6" method="GET" action="{{ route('search') }}">
	<x-input name="q" label="Query" class="w-96" value="{{ $q }}" placeholder="Search items or contacts" />
	<x-button type="submit">Search</x-button>
</form>

<div class="grid gap-4 md:grid-cols-2">
	<x-card title="Items">
		<ul class="divide-y divide-gray-200 dark:divide-gray-800">
			@forelse($items as $item)
				<li class="py-2 text-sm">{{ $item->name }} ({{ $item->sku }})</li>
			@empty
				<li class="py-2 text-sm text-gray-500 dark:text-gray-400">No items found</li>
			@endforelse
		</ul>
	</x-card>

	<x-card title="Contacts">
		<ul class="divide-y divide-gray-200 dark:divide-gray-800">
			@forelse($contacts as $contact)
				<li class="py-2 text-sm">{{ $contact->name }} {{ $contact->email ? '(' . $contact->email . ')' : '' }}</li>
			@empty
				<li class="py-2 text-sm text-gray-500 dark:text-gray-400">No contacts found</li>
			@endforelse
		</ul>
	</x-card>
</div>
@endsection


