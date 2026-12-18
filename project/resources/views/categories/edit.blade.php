@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Edit Category</h2>
    </div>

    <div class="card-body">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @method('PUT')
            @csrf
            @include('categories._form')
        </form>

    </div>
</div>

@endsection