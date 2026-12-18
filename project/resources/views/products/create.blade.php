@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Add New Product</h2>
    </div>

    <div class="card-body">

    <form action="{{ route('products.store') }}"
            method="POST" enctype="multipart/form-data">

            @csrf
            @include('products._form')

        </form>

    </div>
</div>

@endsection