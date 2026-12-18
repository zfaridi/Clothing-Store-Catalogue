@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Edit Product</h2>
    </div>

    <div class="card-body">

        <form action="{{ route('products.update', $product->id) }}"
            method="POST" enctype="multipart/form-data">

            @method('PUT')
            @csrf
            @include('products._form')

        </form>

    </div>
</div>

@endsection