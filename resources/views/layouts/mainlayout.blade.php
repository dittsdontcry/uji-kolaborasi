<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LiteraRent | @yield('title')</title>

    {{-- CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" 
          rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" 
          crossorigin="anonymous">

    {{-- Google Fonts (Inter) --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome (untuk ikon tambahan) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
</head>

<body>
    <div class="main d-flex flex-column min-vh-100">
        {{-- Navbar on Top --}}
        <nav class="navbar navbar-dark navbar-expand-lg bg-primary shadow-sm" style="position:fixed; left:0; right:0; top:0;">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/">LiteraRent</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" 
                        aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @if(Auth::user())
                            <li class="nav-item">
                                <a class="nav-link text-white" href="/logout">Logout</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link text-white" href="/login">Log In</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Content Body --}}
        <div class="content-body flex-grow-1" style="margin-top: 3rem;">
            <div class="row g-0 h-100">
                {{-- Sidebar --}}
                <div class="sidebar col-lg-2 bg-light shadow-sm collapse d-lg-block" id="navbarTogglerDemo03" style="margin-top: 3rem;">
                    <div class="sidebar-content p-3">
                        @if(Auth::user())
                            @if(Auth::user()->role_id == 1)
                                <a href="/dashboard" 
                                   class="sidebar-link {{ request()->route()->uri == 'dashboard' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'dashboard' ? 'page' : '' }}">
                                   <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                                <a href="/book"
                                   class="sidebar-link {{ in_array(request()->route()->uri, ['book', 'book-add', 'book-edit/{slug}', 'book-delete/{slug}', 'book-deleted-list']) ? 'active' : '' }}"
                                   aria-current="{{ in_array(request()->route()->uri, ['book', 'book-add', 'book-edit/{slug}', 'book-delete/{slug}', 'book-deleted-list']) ? 'page' : '' }}">
                                   <i class="bi bi-book me-2"></i>Books
                                </a>
                                <a href="/category"
                                   class="sidebar-link {{ in_array(request()->route()->uri, ['category', 'category-add', 'category-edit/{slug}', 'category-delete/{slug}', 'category-deleted-list']) ? 'active' : '' }}"
                                   aria-current="{{ in_array(request()->route()->uri, ['category', 'category-add', 'category-edit/{slug}', 'category-delete/{slug}', 'category-deleted-list']) ? 'page' : '' }}">
                                   <i class="bi bi-tags me-2"></i>Categories
                                </a>
                                <a href="/book-rent" 
                                   class="sidebar-link {{ request()->route()->uri == 'book-rent' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'book-rent' ? 'page' : '' }}">
                                   <i class="bi bi-cart me-2"></i>Book Rent
                                </a>
                                <a href="/book-return" 
                                   class="sidebar-link {{ request()->route()->uri == 'book-return' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'book-return' ? 'page' : '' }}">
                                   <i class="bi bi-arrow-return-left me-2"></i>Book Return
                                </a>
                                <a href="/user" 
                                   class="sidebar-link {{ in_array(request()->route()->uri, ['user', 'user-registered', 'user-detail/{slug}', 'user-approve/{slug}', 'user-delete/{slug}', 'user-deleted-list']) ? 'active' : '' }}"
                                   aria-current="{{ in_array(request()->route()->uri, ['user', 'user-registered', 'user-detail/{slug}', 'user-approve/{slug}', 'user-delete/{slug}', 'user-deleted-list']) ? 'page' : '' }}">
                                   <i class="bi bi-people me-2"></i>Users
                                </a>
                                <a href="/rent-log" 
                                   class="sidebar-link {{ request()->route()->uri == 'rent-log' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'rent-log' ? 'page' : '' }}">
                                   <i class="bi bi-journal-text me-2"></i>Rent Logs
                                </a>
                                <a href="/logout" 
                                   class="sidebar-link {{ request()->route()->uri == 'logout' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'logout' ? 'page' : '' }}">
                                   <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            @else
                                <a href="/profile" 
                                   class="sidebar-link {{ request()->route()->uri == 'profile' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'profile' ? 'page' : '' }}">
                                   <i class="bi bi-person me-2"></i>Profile
                                </a>
                                <a href="/list-buku" 
                                   class="sidebar-link {{ request()->route()->uri == 'list-buku' ? 'active' : '' }}"
                                   aria-current="{{ request()->route()->uri == 'list-buku' ? 'page' : '' }}">
                                   <i class="bi bi-book me-2"></i>Books
                                </a>
                                <a href="/logout" 
                                   class="sidebar-link">
                                   <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            @endif
                        @else
                            <a href="/login" 
                               class="sidebar-link">
                               <i class="bi bi-box-arrow-in-left me-2"></i>Log In
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Content Body at the Right Side --}}
                <div class="content col-lg-10 p-4 p-lg-5">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" 
            crossorigin="anonymous"></script>
</body>
</html>