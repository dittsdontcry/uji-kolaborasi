@extends('layouts.mainlayout')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Hello, {{ Auth::user()->username }}</h2>
</div>

<div class="row my-5 g-4">
    <div class="col-lg-4 col-md-6">
        <div class="card card-data book shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-book-half me-3"></i>
                <div class="flex-grow-1 text-end">
                    <div class="card-desc">Books</div>
                    <div class="card-count">{{ $bookCount }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="card card-data category shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-card-list me-3"></i>
                <div class="flex-grow-1 text-end">
                    <div class="card-desc">Categories</div>
                    <div class="card-count">{{ $categoryCount }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="card card-data user shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <i class="bi bi-people-fill me-3"></i>
                <div class="flex-grow-1 text-end">
                    <div class="card-desc">Users</div>
                    <div class="card-count">{{ $userCount }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="my-5">
    <h3 class="fw-bold text-dark">Rent Log</h3>
    <x-rent-log-table :rentlogs='$rentlogs'/>
</div>
@endsection