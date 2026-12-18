@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Edit Brand</h2>
    </div>

    <div class="card-body">

        <form action="{{ route('brands.update', $brand->id) }}" method="POST">
            @method('PUT')
            @csrf
            @include('brands._form')
        </form>

    </div>
</div>

@endsection