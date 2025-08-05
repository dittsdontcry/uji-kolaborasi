<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LiteraRent - Rental Buku Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #7952b3;
            --secondary: #61dafb;
            --dark: #212529;
            --light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero {
    min-height: 100vh;
    background: 
        linear-gradient(to left, rgba(72, 0, 239, 0.445), rgba(37, 255, 230, 0.427)),
        url('/images/Untitled.png') no-repeat center center;
    background-size: cover; /* ini akan membuat gambar memenuhi area */
    background-position: center top; /* fokuskan ke atas supaya wajah terlihat */
    position: relative;
    overflow: hidden;
}

        .hero::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(135deg, rgba(121, 82, 179, 0.2) 0%, rgba(97, 218, 251, 0.2) 100%);
            border-radius: 50%;
            top: -50%;
            left: -50%;
            z-index: 0;
        }
        
        .book-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
        }
        
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .book-preview {
            position: relative;
            overflow: hidden;
        }
        
        .book-card img {
            aspect-ratio: 3 / 4;
            height: auto;
            max-height: 300px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.3s ease;
        }
        
        .book-card:hover .book-preview img {
            transform: scale(1.05);
        }
        
        .book-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 20px;
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .book-card:hover .book-overlay {
            opacity: 1;
        }
        
        .book-overlay .btn {
            font-size: 0.85rem;
            padding: 5px 15px;
        }
        
        .card-body {
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .category-badge {
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-right: 10px;
            margin-bottom: 10px;
            display: inline-block;
        }
        
        .rating {
            color: #FFD700;
        }
        
        .btn-primary.rounded-pill {
            transition: all 0.3s ease;
        }
        
        .btn-primary.rounded-pill:hover {
            background-color: #6941a0;
            transform: scale(1.1);
        }
        
        .navbar {
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background-color: white !important;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: #6941a0;
            border-color: #6941a0;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: white;
            font-size: 1.5rem;
        }
        
        .feature-card {
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-card {
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }
        
        .testimonial-card::before {
            content: '\201C';
            font-size: 5rem;
            position: absolute;
            top: -20px;
            left: 20px;
            color: rgba(121, 82, 179, 0.2);
            font-family: Georgia, serif;
        }
        
        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
        }
        
        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0;
            border-radius: 20px;
            margin: 50px 0;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            padding: 50px 0;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: var(--primary);
            transform: translateY(-3px);
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        
        .visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .search-bar {
            border-radius: 50px;
            padding: 15px 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .hero {
                text-align: center;
            }
            
            .hero-image {
                margin-top: 30px;
            }
            
            .feature-icon {
                margin: 0 auto 20px auto;
            }
            
            .feature-card {
                text-align: center;
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .book-overlay {
                padding: 15px;
            }
            .book-overlay h5 {
                font-size: 1rem;
            }
            .book-overlay p {
                font-size: 0.75rem;
            }
            .book-card img {
                max-height: 200px;
            }
        }
        
        /* Book animation */
        @keyframes floatAnimation {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: floatAnimation 3s ease-in-out infinite;
        }
    </style>
</head>
<body x-data="{
    scrolled: false,}" @scroll.window="scrolled = window.pageYOffset > 50">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <span class="text-gradient">LiteraRent</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimoni">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a> <!-- Menambahkan menu Kontak -->
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary rounded-pill px-4" href="#daftar">Daftar Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero d-flex align-items-center" id="beranda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 fade-in" id="hero-text">
                    <h1 class="display-4 fw-bold mb-4" >Baca Buku Impianmu <span class="text-gradient" >Tanpa Batas</span></h1>
                    <p class="lead mb-4">Akses ribuan buku premium dari berbagai genre dengan sistem rental digital yang modern dan terjangkau. Mulai perjalanan literasimu sekarang!</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#koleksi" class="btn btn-primary btn-lg rounded-pill">Jelajahi Koleksi</a>
                        <a href="#cara-kerja" class="btn btn-outline-dark btn-lg rounded-pill">Cara Kerja</a>
                    </div>
                    <div class="mt-4">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div class="d-flex">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgZmlsbD0iI0ZGRDcwMCI+PHBhdGggZD0iTTEyIDEuNzI3bDIuOTcgNi4wMjRjLjE2NS4zMzUuNTA0LjU2Ljg4LjYwMmw2LjY0Ljk2NGMuOTYuMTQuMTM0IDEuMzE2LS40NjUgMS45MTdsLTQuODEgNC42OWMtLjI2OC4yNjEtLjM5LjYzOC0uMzMuMTAxbDEuMTM1IDYuNjJjLjE2NC45NTgtLjg0MiAxLjY5LTEuNzA0IDEuMjM4bC01Ljk0LTMuMTI0Yy0uMzAyLS4xNi0uNjY0LS4xNi0uOTY3IDBsLTUuOTQgMy4xMjRjLS44NjIuNDUzLTEuODY4LS4yOC0xLjcwNC0xLjIzOGwxLjEzNS02LjYyYy4wNi0uMzc0LS4wNjItLjc1LS4zMy0xLjAxTDIuOTc1IDExLjIzNGMtLjYtLjYtLjQyNS0xLjY1LjQ2Ni0xLjkxN2w2LjY0LS45NjRjLjM3LS4wNTQuNzE1LS4yNzguODgtLjYwMkwxMiAxLjcyOHoiLz48L3N2Zz4=" width="24" height="24" alt="star" class="me-1">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgZmlsbD0iI0ZGRDcwMCI+PHBhdGggZD0iTTEyIDEuNzI3bDIuOTcgNi4wMjRjLjE2NS4zMzUuNTA0LjU2Ljg4LjYwMmw2LjY0Ljk2NGMuOTYuMTQuMTM0IDEuMzE2LS40NjUgMS45MTdsLTQuODEgNC42OWMtLjI2OC4yNjEtLjM5LjYzOC0uMzMuMTAxbDEuMTM1IDYuNjJjLjE2NC45NTgtLjg0MiAxLjY5LTEuNzA0IDEuMjM4bC01Ljk0LTMuMTI0Yy0uMzAyLS4xNi0uNjY0LS4xNi0uOTY3IDBsLTUuOTQgMy4xMjRjLS44NjIuNDUzLTEuODY4LS4yOC0xLjcwNC0xLjIzOGwxLjEzNS02LjYyYy4wNi0uMzc0LS4wNjItLjc1LS4zMy0xLjAxTDIuOTc1IDExLjIzNGMtLjYtLjYtLjQyNS0xLjY1LjQ2Ni0xLjkxN2w2LjY0LS45NjRjLjM3LS4wNTQuNzE1LS4yNzguODgtLjYwMkwxMiAxLjcyOHoiLz48L3N2Zz4=" width="24" height="24" alt="star" class="me-1">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgZmlsbD0iI0ZGRDcwMCI+PHBhdGggZD0iTTEyIDEuNzI3bDIuOTcgNi4wMjRjLjE2NS4zMzUuNTA0LjU2Ljg4LjYwMmw2LjY0Ljk2NGMuOTYuMTQuMTM0IDEuMzE2LS40NjUgMS45MTdsLTQuODEgNC42OWMtLjI2OC4yNjEtLjM5LjYzOC0uMzMuMTAxbDEuMTM1IDYuNjJjLjE2NC45NTgtLjg0MiAxLjY5LTEuNzA0IDEuMjM4bC01Ljk0LTMuMTI0Yy0uMzAyLS4xNi0uNjY0LS4xNi0uOTY3IDBsLTUuOTQgMy4xMjRjLS44NjIuNDUzLTEuODY4LS4yOC0xLjcwNC0xLjIzOGwxLjEzNS02LjYyYy4wNi0uMzc0LS4wNjItLjc1LS4zMy0xLjAxTDIuOTc1IDExLjIzNGMtLjYtLjYtLjQyNS0xLjY1LjQ2Ni0xLjkxN2w2LjY0LS45NjRjLjM3LS4wNTQuNzE1LS4yNzguODgtLjYwMkwxMiAxLjcyOHoiLz48L3N2Zz4=" width="24" height="24" alt="star" class="me-1">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgZmlsbD0iI0ZGRDcwMCI+PHBhdGggZD0iTTEyIDEuNzI3bDIuOTcgNi4wMjRjLjE2NS4zMzUuNTA0LjU2Ljg4LjYwMmw2LjY0Ljk2NGMuOTYuMTQuMTM0IDEuMzE2LS40NjUgMS45MTdsLTQuODEgNC42OWMtLjI2OC4yNjEtLjM5LjYzOC0uMzMuMTAxbDEuMTM1IDYuNjJjLjE2NC45NTgtLjg0MiAxLjY5LTEuNzA0IDEuMjM4bC01Ljk0LTMuMTI0Yy0uMzAyLS4xNi0uNjY0LS4xNi0uOTY3IDBsLTUuOTQgMy4xMjRjLS44NjIuNDUzLTEuODY4LS4yOC0xLjcwNC0xLjIzOGwxLjEzNS02LjYyYy4wNi0uMzc0LS4wNjItLjc1LS4zMy0xLjAxTDIuOTc1IDExLjIzNGMtLjYtLjYtLjQyNS0xLjY1LjQ2Ni0xLjkxN2w2LjY0LS45NjRjLjM3LS4wNTQuNzE1LS4yNzguODgtLjYwMkwxMiAxLjcyOHoiLz48L3N2Zz4=" width="24" height="24" alt="star" class="me-1">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgZmlsbD0iI0ZGRDcwMCI+PHBhdGggZD0iTTEyIDEuNzI3bDIuOTcgNi4wMjRjLjE2NS4zMzUuNTA0LjU2Ljg4LjYwMmw2LjY0Ljk2NGMuOTYuMTQuMTM0IDEuMzE2LS40NjUgMS45MTdsLTQuODEgNC42OWMtLjI2OC4yNjEtLjM5LjYzOC0uMzMuMTAxbDEuMTM1IDYuNjJjLjE2NC45NTgtLjg0MiAxLjY5LTEuNzA0IDEuMjM4bC01Ljk0LTMuMTI0Yy0uMzAyLS4xNi0uNjY0LS4xNi0uOTY3IDBsLTUuOTQgMy4xMjRjLS44NjIuNDUzLTEuODY4LS4yOC0xLjcwNC0xLjIzOGwxLjEzNS02LjYyYy4wNi0uMzc0LS4wNjItLjc1LS4zMy0xLjAxTDIuOTc1IDExLjIzNGMtLjYtLjYtLjQyNS0xLjY1LjQ2Ni0xLjkxN2w2LjY0LS45NjRjLjM3LS4wNTQuNzE1LS4yNzguODgtLjYwMkwxMiAxLjcyOHoiLz48L3N2Zz4=" width="24" height="24" alt="star" class="me-1">
                                </div>
                                <p class="mb-0">4.9/5 dari 2500+ pengguna.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-image fade-in" id="hero-image">
                    {{-- <img src="{{asset('images/99.png')}}" class="img-fluid floating" width="600" height="400" alt="Book Collection" loading="lazy"> --}}
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Section -->
    <section class="py-5 mt-5" id="kategori">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="fw-bold mb-3">Jelajahi Berbagai <span class="text-gradient">Kategori</span></h2>
                <p class="lead">Temukan berbagai genre buku untuk memenuhi rasa penasaranmu</p>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 fade-in" x-data="{ selectedCategory: 'all' }">
                <button 
                    @click="selectedCategory = 'all'" 
                    class="btn rounded-pill px-3 py-1 category-badge" 
                    :class="selectedCategory === 'all' ? 'btn-primary' : 'btn-outline-primary'"
                >
                    Semua
                </button>
                @foreach ($categories as $kategor)
                    <button 
                        @click="selectedCategory = '{{ $kategor->name }}'" 
                        class="btn rounded-pill px-3 py-1 category-badge" 
                        :class="selectedCategory === '{{ $kategor->name }}' ? 'btn-primary' : 'btn-outline-primary'"
                    >
                        {{ $kategor->name }}
                    </button>
                @endforeach
            </div>
            <style>
                .book-preview img {
                    width: 100%;
                    height: auto;
                    max-height: 100%;
                    object-fit: contain; /* atau cover, tergantung preferensi */
                    display: block;
                    margin: 0 auto;
                }
            
                .book-preview {
                    height: 250px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    overflow: hidden;
                }
            </style>
            <section>
                <div class="container">
                    <div class="row g-4">
                        @forelse ($books as $book)
                            <div class="col-lg-3 col-md-6 fade-in">
                                <div class="book-card" role="article" aria-labelledby="book-title-{{ $book->id }}">
                                    <div class="book-preview mb-2">
                                        <img 
                                            src="{{ $book->cover ? asset('storage/cover/' . $book->cover) :
                                                'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48bGluZWFyR3JhZGllbnQgeDE9IjUwJSIgeTE9IjAlIiB4Mj0iNTAlIiB5Mj0iMTAwJSIgaWQ9ImEiPjxzdG9wIHN0b3AtY29sb3I9IiM3OTUyQjMiIG9mZnNldD0iMCUiLz48c3RvcCBzdG9wLWNvbG9yPSIjNjFEQUZCIiBvZmZzZXQ9IjEwMCUiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGZpbGw9InVybCgjYSkiIGQ9Ik0wIDBoMzAwdjQwMEgweiIvPjx0ZXh0IGZvbnQtZmFtaWx5PSJBcmlhbC1Cb2xkTVQsIEFyaWFsIiBmb250LXNpemU9IjI0IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iI0ZGRiIgdGV4dC1hbmNob3I9Im1pZGRsZSI+PHRzcGFuIHg9IjE1MCIgeT0iMjAwIj5ObyBJbWFnZTwvdHNwYW4+PC90ZXh0PjwvZz48L3N2Zz4=' }}" 
                                            alt="{{ $book->title }}" 
                                            class="img-fluid rounded" 
                                            loading="lazy"
                                        >
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            {{-- Rating (jika diperlukan) --}}
                                        </div>
                                        <h5 class="card-title" id="book-title-{{ $book->id }}">{{ $book->title }}</h5>
                                        <p class="card-text text-muted mb-1">Oleh {{ Str::before($book->author, ',') }}</p>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <p class="fw-bold mb-0" 
                                               data-bs-toggle="tooltip" 
                                               data-bs-placement="top" 
                                               title="{{ $book->author }}">
                                               {{ Str::limit(Str::before($book->author, ','), 15) }}
                                            </p>
                                            {{-- Tombol pinjam jika ingin diaktifkan --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center fade-in">
                                <p class="text-muted">Belum ada buku yang tersedia saat ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
    
        

{{-- <!-- Koleksi Buku Populer -->
<section class="py-5" id="koleksi">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="fade-in">
                <h2 class="fw-bold">Koleksi <span class="text-gradient">Populer</span></h2>
                <p class="lead">Buku-buku terlaris yang banyak diminati</p>
            </div>
            <div class="d-none d-md-block fade-in">
                <a href="#" class="btn btn-outline-primary rounded-pill">Lihat Semua <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
        
        <div class="row g-4">
            @forelse ($books as $book)
           <div class="col-lg-3 col-md-6 fade-in">
                <div class="book-card" role="article" aria-labelledby="book-title-{{ $book->id }}">
                    <div class="book-preview">
                        <img 
                     src="{{ $book->image ? asset('storage/cover/' . $book->image) :
                         'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48bGluZWFyR3JhZGllbnQgeDE9IjUwJSIgeTE9IjAlIiB4Mj0iNTAlIiB5Mj0iMTAwJSIgaWQ9ImEiPjxzdG9wIHN0b3AtY29sb3I9IiM3OTUyQjMiIG9mZnNldD0iMCUiLz48c3RvcCBzdG9wLWNvbG9yPSIjNjFEQUZCIiBvZmZzZXQ9IjEwMCUiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGZpbGw9InVybCgjYSkiIGQ9Ik0wIDBoMzAwdjQwMEgweiIvPjx0ZXh0IGZvbnQtZmFtaWx5PSJBcmlhbC1Cb2xkTVQsIEFyaWFsIiBmb250LXNpemU9IjI0IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iI0ZGRiIgdGV4dC1hbmNob3I9Im1pZGRsZSI+PHRzcGFuIHg9IjE1MCIgeT0iMjAwIj5ObyBJbWFnZTwvdHNwYW4+PC90ZXh0PjwvZz48L3N2Zz4=' }}" 
                            alt="{{ $book->title }}" 
                            class="img-fluid" 
                            loading="lazy"
                        >
                        <div class="book-overlay" aria-hidden="true">
                            <h5 class="card-title mb-2">{{ $book->title }}</h5>
                            <p class="small mb-3">{{ Str::limit($book->description, 100) }}</p>
                            <a href="" class="btn btn-sm btn-light rounded-pill">Lihat Detail</a>
                        </div>
                    </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="rating" aria-label="Rating {{ $book->rating }} dari 5">
                                    @php
                                        $rating = floatval($book->rating);
                                        $fullStars = floor($rating);
                                        $hasHalfStar = $rating - $fullStars >= 0.5;
                                        $emptyStars = 5 - ceil($rating);
                                    @endphp
                                    @for ($i = 0; $i < $fullStars; $i++)
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                    @endfor
                                    @if ($hasHalfStar)
                                        <i class="fas fa-star-half-alt" aria-hidden="true"></i>
                                    @endif
                                    @for ($i = 0; $i < $emptyStars; $i++)
                                        <i class="far fa-star" aria-hidden="true"></i>
                                    @endfor
                                </div>
                            </div>
                            <h5 class="card-title" id="book-title-{{ $book->id }}">{{ $book->title }}</h5>
                            <p class="card-text text-muted mb-1">Oleh {{ Str::before($book->author, ',') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="fw-bold mb-0" 
                                   data-bs-toggle="tooltip" 
                                   data-bs-placement="top" 
                                   title="{{ $book->author }}">
                                   {{ Str::limit(Str::before($book->author, ','), 15) }}
                                </p>
                                <a href="" class="btn btn-sm btn-primary rounded-pill" aria-label="Pinjam buku {{ $book->title }}">Pinjam</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center fade-in">
                    <p class="text-muted">Belum ada buku yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section> --}}

    <!-- Cara Kerja -->
    <section class="py-5 bg-light" id="cara-kerja">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="fw-bold">Bagaimana <span class="text-gradient">Cara Kerjanya?</span></h2>
                <p class="lead">Proses menyewa buku yang mudah dan cepat</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 fade-in">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-search fa-2x"></i>
                            </div>
                            <h5 class="card-title">1. Pilih Buku</h5>
                            <p class="card-text">Jelajahi koleksi buku kami dan pilih buku yang ingin kamu pinjam.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 fade-in">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                            <h5 class="card-title">2. Tentukan Durasi</h5>
                            <p class="card-text">Pilih berapa lama kamu ingin meminjam buku, mulai dari 1 minggu hingga 1 bulan.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 fade-in">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-credit-card fa-2x"></i>
                            </div>
                            <h5 class="card-title">3. Lakukan konfirmasi ke Admin</h5>
                            <p class="card-text">Konfirmasi ke admin sebelum meminjam buku dengan memberikan data.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 fade-in">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-book-reader fa-2x"></i>
                            </div>
                            <h5 class="card-title">4. Mulai Meminjam</h5>
                            <p class="card-text">Langsung menuju perpustakaan dan menunjukan hasil konfirmasi dari admin kemudian mulai mengambil buku dan jangan lupa di kembalikan. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Utama -->
    <section class="py-5" id="fitur">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="fw-bold">Fitur <span class="text-gradient">Utama</span> Kami</h2>
                <p class="lead">Mengapa memilih LiteraRent untuk kebutuhan bacaan Anda?</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4>Akses Cepat</h4>
                        <p>Dapatkan akses peminjaman secara cepat dan tanpa ngantri.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <h4>Tidak Memerlukan Biaya</h4>
                        <p>Tidak ada harga satu rupiah pun untuk meminjam di LiteraRent.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h4>Koleksi Selalu Baru</h4>
                        <p>Koleksi buku kami terus diperbarui dengan judul-judul terbaru dari berbagai penerbit.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Pilihan Luas</h4>
                        <p>Ribuan judul dari berbagai genre, baik format fisik maupun digital untuk memenuhi selera Anda.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Aman & Terpercaya</h4>
                        <p>Sistem perlindungan data dan transaksi yang aman untuk kenyamanan Anda.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>Dukungan 24/7</h4>
                        <p>Tim support kami siap membantu Anda kapanpun dan dimanapun Anda membutuhkannya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-5 bg-light" id="testimoni">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="fw-bold">Apa Kata <span class="text-gradient">Pelanggan</span> Kami?</h2>
                <p class="lead">Pengalaman nyata dari para pembaca yang telah menggunakan layanan kami</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="testimonial-card">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"LiteraRent adalah solusi sempurna untuk saya yang suka membaca tapi tidak ingin menghabiskan banyak uang untuk membeli buku. Koleksinya lengkap dan pengirimannya cepat!"</p>
                        <div class="d-flex align-items-center">
                            <div class="avatar">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGcgZmlsbD0ibm9uZSIgZmlsbC1ydWxlPSJldmVub2RkIj48cGF0aCBmaWxsPSIjREREIiBkPSJNMCAwaDYwdjYwSDB6Ii8+PHBhdGggZD0iTTMwIDMwYzUuNTIzIDAgMTAtNC40NzcgMTAtMTBzLTQuNDc3LTEwLTEwLTEwLTEwIDQuNDc3LTEwIDEwIDQuNDc3IDEwIDEwIDEwem0wIDRjLTYuOTEyIDAtMTcuNSAzLjUtMTcuNSAxMC41VjUwaDM1di01LjVjMC03LTEwLjU4OC0xMC41LTE3LjUtMTAuNXoiIGZpbGw9IiM1NTUiLz48L2c+PC9zdmc+" alt="User Avatar" loading="lazy">
                            </div>
                            <div>
                                <h6 class="mb-0">Anita Wijaya</h6>
                                <p class="small text-muted mb-0">Mahasiswa</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="testimonial-card">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="mb-4">"Sebagai penggemar buku, saya terkadang kehabisan ruang di rumah. LiteraRent memungkinkan saya tetap membaca banyak buku tanpa harus menyimpan semuanya. Layanan yang brilian!"</p>
                        <div class="d-flex align-items-center">
                            <div class="avatar">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGcgZmlsbD0ibm9uZSIgZmlsbC1ydWxlPSJldmVub2RkIj48cGF0aCBmaWxsPSIjREREIiBkPSJNMCAwaDYwdjYwSDB6Ii8+PHBhdGggZD0iTTMwIDMwYzUuNTIzIDAgMTAtNC40NzcgMTAtMTBzLTQuNDc3LTEwLTEwLTEwLTEwIDQuNDc3LTEwIDEwIDQuNDc3IDEwIDEwIDEwem0wIDRjLTYuOTEyIDAtMTcuNSAzLjUtMTcuNSAxMC41VjUwaDM1di01LjVjMC03LTEwLjU4OC0xMC41LTE3LjUtMTAuNXoiIGZpbGw9IiM1NTUiLz48L2c+PC9zdmc+" alt="User Avatar" loading="lazy">
                            </div>
                            <div>
                                <h6 class="mb-0">Budi Santoso</h6>
                                <p class="small text-muted mb-0">Profesional</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="testimonial-card">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"Saya sangat puas dengan layanan customer service LiteraRent. Ketika saya pernah mengalami masalah, mereka menyelesaikannya dengan sangat cepat dan profesional."</p>
                        <div class="d-flex align-items-center">
                            <div class="avatar">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGcgZmlsbD0ibm9uZSIgZmlsbC1ydWxlPSJldmVub2RkIj48cGF0aCBmaWxsPSIjREREIiBkPSJNMCAwaDYwdjYwSDB6Ii8+PHBhdGggZD0iTTMwIDMwYzUuNTIzIDAgMTAtNC40NzcgMTAtMTBzLTQuNDc3LTEwLTEwLTEwLTEwIDQuNDc3LTEwIDEwIDQuNDc3IDEwIDEwIDEwem0wIDRjLTYuOTEyIDAtMTcuNSAzLjUtMTcuNSAxMC41VjUwaDM1di01LjVjMC03LTEwLjU4OC0xMC41LTE3LjUtMTAuNXoiIGZpbGw9IiM1NTUiLz48L2c+PC9zdmc+" alt="User Avatar" loading="lazy">
                            </div>
                            <div>
                                <h6 class="mb-0">Dewi Suryani</h6>
                                <p class="small text-muted mb-0">Guru</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 fade-in">
                <a href="#" class="btn btn-outline-primary rounded-pill">Lihat Lebih Banyak Testimoni</a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5" id="faq">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="fw-bold">Pertanyaan yang <span class="text-gradient">Sering Diajukan</span></h2>
                <p class="lead">Temukan jawaban untuk pertanyaan-pertanyaan umum tentang layanan kami</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8 fade-in">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Bagaimana cara menyewa buku di LiteraRent?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Menyewa buku di LiteraRent sangat mudah. Anda cukup membuat akun, memilih buku yang ingin disewa, menentukan durasi penyewaan, melakukan pembayaran, dan buku akan dikirimkan ke alamat Anda. Untuk e-book, Anda bisa langsung mengaksesnya setelah pembayaran berhasil.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Berapa lama durasi penyewaan yang tersedia?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Kami menawarkan beberapa pilihan durasi penyewaan, mulai dari 1 minggu, 2 minggu, hingga 1 bulan. Anda bisa memilih durasi yang sesuai dengan kebutuhan dan kecepatan membaca Anda.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Bagaimana jika saya terlambat mengembalikan buku?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Jika Anda terlambat mengembalikan buku, akan dikenakan biaya tambahan per hari. Namun, Anda juga bisa memperpanjang masa sewa sebelum masa sewa berakhir untuk menghindari denda keterlambatan.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    Apakah LiteraRent tersedia di seluruh Indonesia?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, layanan LiteraRent tersedia di seluruh Indonesia untuk format e-book. Untuk buku fisik, saat ini kami melayani pengiriman ke kota-kota besar di Jawa, Sumatera, Kalimantan, Sulawesi, dan Bali. Kami terus berupaya memperluas jangkauan layanan kami.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 fade-in">
                <p>Masih punya pertanyaan lain?</p>
                <a href="#" class="btn btn-outline-primary rounded-pill">Hubungi Kami</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 mb-5" id="daftar">
        <div class="container">
            <div class="cta-section rounded-4 shadow-lg fade-in">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-7 px-5">
                        <h2 class="fw-bold display-5 mb-4">Mulai Petualangan Literasimu Sekarang!</h2>
                        <p class="lead mb-4">Daftar gratis dan segera meminjam buku di perpustakaan SMK Negeri 6 Jember.</p>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ route('signup') }}" class="btn btn-light btn-lg rounded-pill w-100">Daftar Sekarang</a>
                            </div>
                        </div>   
                        <p class="small mt-3">Dengan mendaftar, Anda menyetujui syarat dan ketentuan yang berlaku.</p>
                    </div>
                    <div class="col-lg-4 d-none d-lg-block pe-5">
                          <img src="{{ asset('images/join.png') }}" alt="Books" class="img-fluid floating" loading="lazy">
                </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <!-- Footer -->
    <footer id="kontak" class="pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 fade-in">
                    <h4 class="fw-bold mb-4"><span class="text-gradient">LiteraRent</span></h4>
                    <p>Platform rental buku modern untuk para pencinta literasi di Indonesia. Akses ribuan buku premium dengan harga terjangkau.</p>
                    <div class="d-flex mt-4">
                        <a href="#" class="social-icon me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 fade-in">
                    <h5 class="mb-4">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#beranda" class="text-white text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="#koleksi" class="text-white text-decoration-none">Koleksi</a></li>
                        <li class="mb-2"><a href="#fitur" class="text-white text-decoration-none">Fitur</a></li>
                        <li class="mb-2"><a href="#testimoni" class="text-white text-decoration-none">Testimoni</a></li>
                        <li class="mb-2"><a href="#faq" class="text-white text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 fade-in">
                    <h5 class="mb-4">Kategori</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Fiksi</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Non-Fiksi</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Bisnis</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Teknologi</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Self-Help</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-4 fade-in">
                    <h5 class="mb-4">Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 d-flex align-items-center">
                            <i class="fas fa-map-marker-alt me-3"></i>
                            <span>Jl. Buku No. 123, Jakarta Selatan</span>
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="fas fa-phone-alt me-3"></i>
                            <span>+62 (21) 1234-5678</span>
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="fas fa-envelope me-3"></i>
                            <span>info@literarent.id</span>
                        </li>
                    </ul>
                    <div class="mt-4">
                        <h6 class="mb-3">Berlangganan Newsletter</h6>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email Anda">
                            <button class="btn btn-primary">Kirim</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="mt-5 mb-4 border-secondary">
            
            <div class="row align-items-center fade-in">
                <div class="col-md-6">
                    <p class="mb-0">© 2025 LiteraRent. All Rights Reserved.</p>
                </div>
                <div class="col-md-6">
                    <ul class="list-inline text-md-end mb-0">
                        <li class="list-inline-item"><a href="#" class="text-white text-decoration-none">Syarat & Ketentuan</a></li>
                        <li class="list-inline-item ms-3"><a href="#" class="text-white text-decoration-none">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    

    <!-- Bootstrap & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Lazy loading for fade-in elements
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('visible');
                        }, 100);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '0px 0px -100px 0px',
                threshold: 0.1
            });
            
            fadeElements.forEach(element => {
                observer.observe(element);
            });
        });
    </script>
</body>
</html>