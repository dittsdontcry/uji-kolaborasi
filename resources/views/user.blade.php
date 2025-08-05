@extends('layouts.mainlayout')

@section('title', 'User')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">List of Users</h2>
</div>

<div class="upper-btn my-4 d-flex justify-content-end gap-2">
    <a href="/user-registered" class="btn btn-primary"><i class="bi bi-list-ul me-2"></i>Registered Users</a>
    <a href="/user-deleted-list" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Deleted Users</a>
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
                        <th scope="col">Username</th>
                        <th scope="col" class="text-center">Phone</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->username }}</td>
                            <td class="text-center">{{ $item->phone ?: '-' }}</td>
                            <td class="text-center">
                                <a href="/user-detail/{{ $item->slug }}" class="btn btn-primary btn-sm me-1">
                                    <i class="bi bi-info-circle"></i> Details
                                </a>
                                <a href="/user-delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash3"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection