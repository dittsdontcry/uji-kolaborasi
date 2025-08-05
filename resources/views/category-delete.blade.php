@extends('layouts.mainlayout')

@section('title', 'Delete Category')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Delete Category</h2>
</div>

<div class="my-5 col-lg-6 mx-auto">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 text-center">
            <strong class="d-block mb-4 fs-5">
                Are you sure you want to delete the category "<span class="text-primary">{{ $categories->name }}</span>"?
            </strong>
            <form action="/category-destroy/{{ $categories->slug }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger flex-fill me-2">Delete</button>
            </form>
            <a href="/category" class="btn btn-secondary flex-fill">Cancel</a>
        </div>
    </div>
</div>
@endsection