
@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <div class="d-flex align-items-center">
            <h2 class="mb-0">All Products</h2>

            <div class="ml-auto">
                <a href="{{ route('products.create') }}" class="btn btn-success">
                    Add New
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">

        @include('products._filters')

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
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->brand->name }}</td>
                        <td>{{ $product->category->name }}</td>

                        <td>
                            <a href="{{ route('products.show', [$product->id, $product->slug]) }}"
                            class="btn btn-sm btn-outline-info">
                                Show
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}"
                            class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>
                            <a href="{{ route('products.destroy', $product->id) }}"
                            class="btn-delete btn btn-sm btn-outline-danger">
                                Delete
                            </a>
                            
                            @include('wishlist._button')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <form id="form-delete" method="POST" style="display: none">
        @csrf
        @method('DELETE')
    </form>
    </div>
</div>

@endsection
