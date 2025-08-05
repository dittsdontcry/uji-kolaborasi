@extends('layouts.mainlayout')

@section('title', 'Book Return')

@section('content')

{{-- jQuery dan Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    :root {
        --primary: #7952b3;
        --secondary: #61dafb;
        --dark: #212529;
        --light: #f8f9fa;
    }

    /* Container Form */
    .return-form-container {
        padding: 40px 20px;
        background-color: var(--light);
        min-height: 80vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Judul */
    .return-form-container h2 {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 30px;
        text-align: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Form */
    .return-form {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 600px;
    }

    /* Form Label */
    .form-label {
        font-weight: 500;
        color: var(--dark);
        margin-bottom: 8px;
    }

    /* Select2 Customization */
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da;
        border-radius: 8px;
        height: 40px;
        padding: 6px 12px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .select2-container--default .select2-selection--single:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(121, 82, 179, 0.25);
        outline: none;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
        color: var(--dark);
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--primary);
    }

    .select2-container--default .select2-results__option {
        padding: 8px 12px;
    }

    /* Alert */
    .alert {
        border-radius: 8px;
        padding: 15px;
        font-size: 1rem;
        text-align: center;
        width: 100%;
        max-width: 600px;
        margin: 0 auto 20px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }

    /* Tombol Submit */
    .edit-category-btn .btn-success {
        background-color: var(--primary);
        border-color: var(--primary);
        border-radius: 50px;
        padding: 10px 30px;
        font-weight: 500;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 200px;
    }

    .edit-category-btn .btn-success:hover {
        background-color: #6941a0;
        border-color: #6941a0;
        transform: scale(1.05);
    }

    /* Responsivitas */
    @media (max-width: 576px) {
        .return-form {
            padding: 20px;
        }

        .return-form-container h2 {
            font-size: 1.75rem;
        }

        .edit-category-btn .btn-success {
            max-width: 100%;
        }
    }
</style>

<div class="return-form-container">
    <h2>Return Form</h2>

    <div class="return-form">
        @if(session('message'))
            <div class="alert {{ session('alert-class') }}">
                {{ session('message') }}
            </div>
        @endif

        <form action="book-return" method="post">
            @csrf
            <div class="mb-3">
                <label for="user" class="form-label">User</label>
                <select name="user_id" id="user" class="form-control inputbox" required>
                    <option value="">Select user</option>
                    @foreach ($users as $item)
                        <option value="{{ $item->id }}">{{ $item->username }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="book" class="form-label">Book</label>
                <select name="book_id" id="book" class="form-control inputbox" required>
                    <option value="">Select book</option>
                    @foreach ($books as $item)
                        <option value="{{ $item->id }}">{{ $item->book_code }} - {{ $item->title }}</option>
                    @endforeach
                </select>
                @error('book_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="edit-category-btn d-flex justify-content-center align-items-center">
                <button class="btn btn-success" type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>

{{-- Javascript --}}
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