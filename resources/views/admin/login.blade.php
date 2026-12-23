<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

        <div class="card border-0 shadow rounded-4" style="width: 100%; max-width: 420px;">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <div class="text-primary mb-3">
                        <i class="bi bi-shield-lock-fill display-4"></i>
                    </div>

                    <h3 class="fw-bold mb-1">Administrator Login</h3>

                    <p class="text-muted small">
                        Barangay Bagacay Open Desk
                    </p>

                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.authenticate') }}">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter administrator email"
                            value="{{ old('email') }}"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In

                    </button>

                </form>

                <div class="text-center mt-4">

                    <a href="{{ route('home') }}" class="text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Homepage
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>
</html>