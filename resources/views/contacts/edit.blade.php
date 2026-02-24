@extends('layouts.app')

@section('content')
<h4 class="mb-3">Edit Contact</h4>
<form method="POST" action="{{ route('contacts.update', $contact) }}" class="card border-0 shadow-sm p-3">
    @csrf
    @method('PUT')
    @include('contacts._form')
</form>
@endsection


