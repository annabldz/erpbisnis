@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Item Details</h4>
    <div>
        <a href="{{ route('items.edit', $item) }}" class="btn btn-black">Edit</a>
        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-muted small">Name</div>
                <div class="fw-semibold">{{ $item->name }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">SKU</div>
                <div class="fw-semibold">{{ $item->sku }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Category</div>
                <div class="fw-semibold">{{ $item->category?->name }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Unit</div>
                <div class="fw-semibold">{{ $item->unit }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Price</div>
                <div class="fw-semibold">{{ number_format($item->price, 2) }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Stock</div>
                <div class="fw-semibold">{{ $item->stock_quantity }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Status</div>
                <div class="fw-semibold">{{ ucfirst($item->status) }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Description</div>
                <div>{{ $item->description }}</div>
            </div>
        </div>
    </div>
</div>
@endsection


