
@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Product Details</h2>
    </div>

    <div class="card-body">

        <p><strong>Name:</strong> {{ $product->name }}</p>

        <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>

        <p><strong>Price:</strong> €{{ $product->price }}</p>

        <p><strong>Size:</strong> {{ $product->size }}</p>

        <p><strong>Brand:</strong> {{ $product->brand->name }}</p>

        <p><strong>Category:</strong> {{ $product->category->name }}</p>

        @if($product->image)
            <p><strong>Image:</strong></p>
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="img-fluid"
                 width="200">
        @endif

        @include('wishlist._button')
        
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            Back to Products
        </a>

    </div>
</div>

@endsection
