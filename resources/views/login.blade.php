<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Campus Energy System - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <style>
        [v-cloak] .alert[v-if],
        [v-cloak] .invalid-feedback[v-if] {
            display: none !important;
        }
    </style>

    @vite(['resources/js/app.js'])
</head>

<body>
    <div id="login-app" v-cloak>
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

                    <form @submit.prevent="handleLogin" class="needs-validation" novalidate>
                        <div v-if="error" class="alert alert-danger py-2 small" role="alert">
                            @{{ error }}
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control" id="username" v-model="form.username"
                                :class="{ 'is-invalid': errors.username }" placeholder="Enter username" required>
                            <div v-if="errors.username" class="invalid-feedback d-block">
                                @{{ errors.username }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" id="password" v-model="form.password"
                                :class="{ 'is-invalid': errors.password }" placeholder="Enter password" required>
                            <div v-if="errors.password" class="invalid-feedback d-block">
                                @{{ errors.password }}
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold py-2" :disabled="loading">
                            <span v-if="loading">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                Logging in...
                            </span>
                            <span v-else>
                                Log In
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
