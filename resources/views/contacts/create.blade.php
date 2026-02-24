@extends('layouts.app')

@section('content')
<h4 class="mb-3">Add Contact</h4>
<form method="POST" action="{{ route('contacts.store') }}" class="card border-0 shadow-sm p-3">
    @csrf
    @include('contacts._form')
</form>
@endsection


