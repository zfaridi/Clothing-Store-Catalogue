@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <h2 class="mb-0">Add New Category</h2>
    </div>

    <div class="card-body">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            @include('categories._form')
        </form>

    </div>
</div>

@endsection
