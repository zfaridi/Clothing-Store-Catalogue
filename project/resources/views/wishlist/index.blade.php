@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">My Wishlist</h2>
    </div>

    <div class="card-body">

        @if($products->isEmpty())

            <p>Your wishlist is empty.</p>

        @else

            <table class="table table-striped table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->name }}</td>
                            <td>€{{ $product->price }}</td>
                            <td>{{ $product->brand->name }}</td>
                            <td>{{ $product->category->name }}</td>

                            <td>
                                <a href="{{ route('products.show',
                                    [$product->id, $product->slug]) }}"
                                    class="btn btn-sm btn-outline-info">
                                    Show
                                </a>

                                @include('wishlist._button')
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        @endif

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Back to Products
        </a>

    </div>
</div>

@endsection