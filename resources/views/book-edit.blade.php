@extends('layouts.mainlayout')

@section('title', 'Edit Book')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="mb-4">
    <h2 class="fw-bold text-dark">Edit Book</h2>
</div>

<div class="my-5 col-lg-8 mx-auto">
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

            <form action="/book-edit/{{ $books->slug }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="book_code" class="form-label fw-medium">Book Code</label>
                    <input type="text" name="book_code" id="book_code" class="form-control" 
                           placeholder="Enter book code" value="{{ old('book_code', $books->book_code) }}"
                           aria-describedby="book_code_help">
                    <small id="book_code_help" class="form-text text-muted">Unique code for the book (e.g., BK001).</small>
                </div>

                <div class="mb-4">
                    <label for="title" class="form-label fw-medium">Title</label>
                    <input type="text" name="title" id="title" class="form-control" 
                           placeholder="Enter book title" value="{{ old('title', $books->title) }}">
                </div>

                {{-- Author field --}}
                <div class="mb-4">
                    <label for="author" class="form-label fw-medium">Author</label>
                    <input type="text" name="author" id="author" class="form-control" 
                           placeholder="Enter author's name" value="{{ old('author', $books->author) }}">
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label fw-medium">Cover Image</label>
                    <div class="mb-2">
                        @if($books->cover)
                            <img src="{{ asset('storage/cover/'.$books->cover) }}" alt="{{ $books->title }}" 
                                 class="img-fluid rounded" style="max-width: 120px;">
                        @else
                            <img src="{{ asset('images/cover-not-available.jpg') }}" alt="No cover" 
                                 class="img-fluid rounded" style="max-width: 120px;">
                        @endif
                    </div>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <small class="form-text text-muted">Upload a new image (max 2MB, JPG/PNG).</small>
                </div>

                <div class="mb-4">
                    <label for="category" class="form-label fw-medium">
                        Categories
                        <span class="text-muted small">
                            (Current: {{ $books->categories->pluck('name')->implode(', ') }})
                        </span>
                    </label>
                    <select name="categories[]" id="category" class="form-control select-multiple" 
                            multiple aria-describedby="category_help">
                        @foreach ($categories as $item)
                            <option value="{{ $item->id }}" 
                                    {{ $books->categories->contains('id', $item->id) ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    <small id="category_help" class="form-text text-muted">Select one or more categories.</small>
                </div>

                <div class="mt-4 d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary flex-fill">Update Book</button>
                    <a href="/book" class="btn btn-secondary flex-fill text-center">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select-multiple').select2({
            placeholder: "Select categories",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endsection
