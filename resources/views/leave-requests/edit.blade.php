@extends('layouts.app')

@section('content')
<div class="mb-6">
    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">People</p>
    <h2 class="text-xl font-semibold">Edit Leave Request</h2>
</div>

<form method="POST" action="{{ route('leave-requests.update', $leaveRequest) }}" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
    @csrf
    @method('PUT')
    @include('leave-requests._form')
</form>
@endsection


