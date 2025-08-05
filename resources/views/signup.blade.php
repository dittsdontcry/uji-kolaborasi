<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rental Book | Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" 
          rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="main d-flex flex-column justify-content-center align-items-center">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(session('status'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        <div class="signup-box card shadow-sm border-0">
            <div class="card-body">
                <h3 class="text-center mb-4">Sign Up</h3>
                <form action="" method="post">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" type="text" name="username" id="username" value="{{ old('username') }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" type="password" name="password" id="password">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control" type="text" name="phone" id="phone" value="{{ old('phone') }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control" rows="5" name="address" id="address" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <button class="btn btn-primary form-control" type="submit">Sign Up</button>
                    </div>
                    <div class="text-center">
                        Have an account? <a href="/login">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" 
            crossorigin="anonymous"></script>
</body>
</html>