@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-4">
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Inventory</p>
        <h2 class="text-xl font-semibold">Edit Item</h2>
    </div>
    <x-card>
        <form method="POST" action="{{ route('items.update', $item) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('items._form')
        </form>
    </x-card>
</div>
@endsection


