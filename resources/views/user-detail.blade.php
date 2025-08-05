@extends('layouts.mainlayout')

@section('title', 'User Detail')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Detail User: {{ $users->username }}</h2>
</div>

<div class="my-5 d-flex justify-content-end">
    @if($users->status == 'inactive')
        <a href="/user-approve/{{ $users->slug }}" class="btn btn-primary">
            <i class="bi bi-check-lg me-2"></i>Approve User
        </a>
    @else
        <a href="/user" class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>List of Users
        </a>
    @endif
</div>

@if(session('status'))
    <div class="my-5 alert alert-success">
        {{ session('status') }}
    </div>
@endif

<div class="my-5">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th>Username</th>
                    <td>{{ $users->username }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $users->phone ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $users->address }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $users->status }}</td>
                </tr>
                <tr>
                    <th>Logs</th>
                    <td><x-rent-log-table :rentlogs='$rentlogs'/></td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection