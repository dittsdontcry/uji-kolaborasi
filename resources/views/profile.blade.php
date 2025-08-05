@extends('layouts.mainlayout')

@section('title', 'Profile')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Profile</h2>
</div>

<div class="my-5">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="fw-bold text-dark mb-4">Rent Logs</h3>
            <x-rent-log-table :rentlogs='$rentlogs'/>
        </div>
    </div>
</div>
@endsection