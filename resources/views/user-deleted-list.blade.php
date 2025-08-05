@extends('layouts.mainlayout')

@section('title', 'Deleted Users')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Deleted Users</h2>
</div>

@if(session('status'))
    <div class="my-5 alert alert-success">
        {{ session('status') }}
    </div>
@endif

<div class="my-5 d-flex justify-content-end">
    <a href="/user" class="btn btn-primary">
        <i class="bi bi-arrow-left me-2"></i>User List
    </a>
</div>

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
                    @forelse ($deletedUsers as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->username }}</td>
                            <td class="text-center">{{ $item->phone ?: '-' }}</td>
                            <td class="text-center">
                                <a href="/user-restore/{{ $item->slug }}" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Restore
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No deleted users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection