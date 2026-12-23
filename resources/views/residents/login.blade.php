<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resident Login | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="card border-0 shadow-sm rounded-4" style="max-width: 450px; width: 100%;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 55px;"></i>

                <h3 class="fw-bold mt-3">Resident Login</h3>

                <p class="text-muted">
                    Barangay Bagacay Online Services
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('resident.authenticate') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted mb-1">
                    Don't have an account?
                </p>

                <a href="{{ route('residents.register') }}" class="text-decoration-none fw-semibold">
                    Register Here
                </a>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-muted text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Homepage
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
