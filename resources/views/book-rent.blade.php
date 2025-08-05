@extends('layouts.mainlayout')

@section('title', 'Book Rent')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="mb-4">
    <h2 class="fw-bold text-dark">Rent Form</h2>
</div>

<div class="my-5 col-lg-6 mx-auto">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            @if(session('message'))
                <div class="alert {{ session('alert-class') }}">
                    {{ session('message') }}
                </div>
            @endif

            <form action="/book-rent" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="user" class="form-label fw-medium">User</label>
                    <select name="user_id" id="user" class="form-control inputbox" required>
                        <option value="">Select user</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->username }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <span class="text-danger small mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="book" class="form-label fw-medium">Book</label>
                    <select name="book_id" id="book" class="form-control inputbox" required>
                        <option value="">Select book</option>
                        @foreach ($books as $item)
                            <option value="{{ $item->id }}">{{ $item->book_code }} - {{ $item->title }}</option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <span class="text-danger small mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary flex-fill">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.inputbox').select2({
            placeholder: "Select an option",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endsection