@extends('layouts.mainlayout')

@section('title', 'Category')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">List of Categories</h2>
</div>

<div class="upper-btn my-4 d-flex justify-content-end gap-2">
    <a href="/category-add" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Category</a>
    <a href="/category-deleted-list" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Deleted Categories</a>
</div>

@if(session('status'))
    <div class="my-5 alert alert-success">
        {{ session('status') }}
    </div>
@endif

<div class="my-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Name</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td class="text-center">
                                <a href="/category-edit/{{ $item->slug }}" class="btn btn-primary btn-sm me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="/category-delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash3"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection