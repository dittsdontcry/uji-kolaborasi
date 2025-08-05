@extends('layouts.mainlayout')

@section('title', 'Delete User')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Delete User</h2>
</div>

<div class="my-5 col-lg-6 mx-auto">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 text-center">
            <strong class="d-block mb-4 fs-5">
                Are you sure you want to delete the user "<span class="text-primary">{{ $users->username }}</span>"?
            </strong>
            <div class="d-flex justify-content-center gap-3">
                <a href="/user-destroy/{{ $users->slug }}" class="btn btn-danger flex-fill">Delete</a>
                <a href="/user" class="btn btn-secondary flex-fill">Cancel</a>
            </div>
        </div>
    </div>
</div>
@endsection 