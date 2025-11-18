<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Campus Energy System - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <div class="login-container d-flex align-items-center justify-content-center">
        <div class="login-box shadow-lg rounded-4 overflow-hidden d-flex flex-md-row flex-column">
            <div class="login-image col-md-6 d-none d-md-block"></div>
            <div class="col-md-6 col-12 p-4 p-md-4 d-flex flex-column justify-content-center bg-white">
                <div class="text-left mb-4">
                    <img src="{{ asset('images/SCES.png') }}" alt="SCES Logo" class="mb-3"
                        style="width: 150px; border-radius: 10px;">
                    <h4 class="fw-bold mb-1">Welcome Back!</h4>
                    <p class="text-muted small mb-0">Log in to your account</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                            id="username" name="username" value="{{ old('username') }}" 
                            placeholder="Enter username" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                            id="password" name="password" placeholder="Enter password" required>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                        Log In
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
