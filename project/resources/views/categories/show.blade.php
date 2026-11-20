
@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Category Details</h2>
    </div>

    <div class="card-body">

        <p><strong>Name:</strong> {{ $category->name }}</p>

        <p><strong>Description:</strong> {{ $category->description ?? 'N/A' }}</p>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back to Categories
        </a>

    </div>
</div>

@endsection
