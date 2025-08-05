@extends('layouts.mainlayout')

@section('title', 'Book')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">List of Books</h2>
</div>

{{-- Form Filter --}}
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ url('book') }}" class="row g-3 align-items-center">
            <div class="col-md-5">
                <input type="text" name="title" class="form-control" placeholder="Search by title..." value="{{ request('title') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Filter
                </button>
                <a href="{{ url('book') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tombol atas --}}
<div class="upper-btn my-4 d-flex justify-content-end gap-2">
    <a href="/list-buku" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Main Book List</a>
    <a href="/book-add" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Book</a>
    <a href="/book-deleted-list" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Deleted Books</a>
</div>

{{-- Alert status --}}
@if(session('status'))
    <div class="my-5 alert alert-success">
        {{ session('status') }}
    </div>
@endif

{{-- Tabel Buku --}}
<div class="my-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Cover</th>
                        <th scope="col">Code</th>
                        <th scope="col">Title</th>
                        <th scope="col">Author</th>
                        <th scope="col">Category</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($item->cover)
                                    <img src="{{ asset('storage/cover/' . $item->cover) }}" alt="{{ $item->title }}" width="60" height="80" style="object-fit: cover;">
                                @else
                                    <span class="text-muted fst-italic">No cover</span>
                                @endif
                            </td>
                            <td>{{ $item->book_code }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->author }}</td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($item->categories as $category)
                                        <li>{{ $category->name }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="text-center">
                                <span class="{{ $item->status == 'In stock' ? 'text-success' : 'text-danger' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/book-edit/{{ $item->slug }}" class="btn btn-primary btn-sm me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="/book-delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash3"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No books found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
    