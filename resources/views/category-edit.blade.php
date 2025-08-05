@extends('layouts.mainlayout')

@section('title', 'Edit Category')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Edit Category</h2>
</div>

<div class="my-5 col-lg-6 mx-auto">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/category-edit/{{ $categories->slug }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="form-label fw-medium">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           placeholder="Enter category name" value="{{ old('name', $categories->name) }}"
                           aria-describedby="name_help">
                    <small id="name_help" class="form-text text-muted">e.g., Fiction, Non-Fiction</small>
                </div>

                <div class="mt-4 d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary flex-fill">Update</button>
                    <a href="/category" class="btn btn-secondary flex-fill text-center">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection