@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Items</p>
        <h2 class="text-xl font-semibold">Edit Category</h2>
    </div>
    <x-card>
        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('categories._form')
        </form>
    </x-card>
</div>
@endsection


