
@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Brand Details</h2>
    </div>

    <div class="card-body">

        <p><strong>Name:</strong> {{ $brand->name }}</p>

        <p><strong>Description:</strong> {{ $brand->description ?? 'N/A' }}</p>

        <a href="{{ route('brands.index') }}" class="btn btn-secondary">
            Back to Brands
        </a>

    </div>
</div>

@endsection
