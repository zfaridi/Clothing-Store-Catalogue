
@extends('layouts.main')

@section('content')

<div class="card">

    <div class="card-header">
        <div class="d-flex align-items-center">
            <h2 class="mb-0">All Categories</h2>

            <div class="ml-auto">
                <a href="{{ route('categories.create') }}" class="btn btn-success">
                    Add New
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>

                        <td>
                            <a href="{{ route('categories.show', [$category->id, $category->slug]) }}"
                            class="btn btn-sm btn-outline-info">
                                Show
                            </a>
                            <a href="{{ route('categories.edit', $category->id) }}"
                            class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>
                            <a href="{{ route('categories.destroy', $category->id) }}"
                            class="btn-delete btn btn-sm btn-outline-danger">
                                Delete
                            </a>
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
