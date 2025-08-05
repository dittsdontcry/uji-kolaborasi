@extends('layouts.mainlayout')

@section('title', 'Book')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark">Book List</h2>
</div>

<form action="" method="get" class="mb-5">
    <div class="row g-3">
        <div class="col-12 col-sm-6">
            <select name="category" id="category" class="form-control">
                <option value="">Select category</option>
                @foreach ($categories as $item)
                    <option value="{{ $item->id }}" {{ request('category') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-6">
            <div class="input-group">
                <input type="text" name="title" class="form-control" placeholder="Search by title" 
                       value="{{ request('title') }}">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </div>
    </div>
</form>

<div class="my-5">
    <div class="row g-4">
        @forelse ($books as $item)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $item->cover && file_exists(storage_path('app/public/cover/'.$item->cover)) ? 
                                 asset('storage/cover/'.$item->cover) : 
                                 asset('images/cover-not-available.jpg') }}" 
                         class="card-img-top" alt="{{ $item->title }}" draggable="false">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $item->title }}</h5>
                            <p class="card-text text-muted">{{ $item->book_code }}</p>
                            <ul class="list-unstyled mb-2">
                                @foreach ($item->categories as $category)
                                    <li>{{ $category->name }}</li>
                                @endforeach
                            </ul>
                            <p class="fw-bold card-text text-end {{ $item->status == 'In stock' ? 'text-success' : 'text-danger' }}">
                                {{ $item->status }}
                            </p>
                        </div>
                        <div class="mt-3">
                            <a href="{{ url('/book-detail/' . $item->slug) }}" class="btn btn-sm btn-outline-primary w-100 mb-2">Detail</a>

                            @auth
                                @if ($item->status === 'In stock')
                                    <form action="{{ url('/book-rent/' . $item->slug) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary w-100">Pinjam</button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-secondary w-100" disabled>Dipinjam</button>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">
                No books found.
            </div>
        @endforelse
    </div>
</div>
@endsection
