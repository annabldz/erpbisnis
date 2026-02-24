@extends('layouts.app')

@section('content')
<div class="mb-6">
    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Inventory</p>
    <h2 class="text-xl font-semibold">Edit Stock Transaction</h2>
</div>

<form method="POST" action="{{ route('stock-transactions.update', $transaction) }}" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
    @csrf
    @method('PUT')
    @include('stock-transactions._form')
</form>
@endsection


