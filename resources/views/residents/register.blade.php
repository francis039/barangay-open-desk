<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resident Registration | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <nav class="navbar bg-white shadow-sm">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand fw-bold text-primary">
                <i class="bi bi-buildings-fill me-2"></i>
                Barangay Bagacay
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>
    </nav>
    <section class="container py-3">
        <div class="text-center mb-3">
            <div class="mb-2">
                <i class="bi bi-person-fill-add text-primary display-5"></i>
            </div>
            <h3 class="fw-bold mb-1">Resident Registration</h3>
            <p class="text-muted small mb-0">
                Join our community by providing your information.
            </p>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-3 p-md-4">
                        @if (session('success'))
                            <div class="alert alert-success py-2 small">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                Please check the form and correct the errors.
                            </div>
                        @endif
                        <form method="POST" action="{{ route('residents.store') }}">
                            @csrf
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-person-vcard text-primary me-2"></i>
                                Personal Information
                            </h5>
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold mb-1">
                                        Full Name
                                    </label>
                                    <input
                                        type="text"
                                        name="full_name"
                                        class="form-control @error('full_name') is-invalid @enderror"
                                        placeholder="Enter your complete name"
                                        value="{{ old('full_name') }}"
                                        required
                                    >
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Date of Birth
                                    </label>
                                    <input
                                        type="date"
                                        name="birth_date"
                                        class="form-control @error('birth_date') is-invalid @enderror"
                                        value="{{ old('birth_date') }}"
                                        required
                                    >
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Sex 
                                    </label>
                                    <select
                                        name="sex"
                                        class="form-select @error('sex') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">Select sex</option>
                                        <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>

                                    @error('sex')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold mb-1">
                                        Complete Address
                                    </label>
                                    <textarea
                                        name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        rows="2"
                                        placeholder="House No., Street, Purok/Sitio, Barangay"
                                        required>{{ old('address') }}
                                    </textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <hr class="my-3">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-telephone text-primary me-2"></i>
                                Contact Information
                            </h5>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Contact Number
                                    </label>
                                    <input
                                        type="text"
                                        name="contact_number"
                                        class="form-control @error('contact_number') is-invalid @enderror"
                                        placeholder="09XXXXXXXXX"
                                        value="{{ old('contact_number') }}"
                                        required
                                    >
                                    @error('contact_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Email Address 
                                    </label>
                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="example@email.com"
                                        value="{{ old('email') }}"
                                        required
                                    >
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <hr class="my-3">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-shield-lock text-primary me-2"></i>
                                Account Information
                            </h5>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Password 
                                    </label>
                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimum 8 characters"
                                        required
                                    >
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">
                                        Confirm Password 
                                    </label>
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Re-enter password"
                                        required
                                    >
                                </div>
                                <div class="alert alert-info border-0 mt-3">
                                    <strong>Note:</strong>
                                    <p class="mb-0">
                                        Remember your entered password. As you will use this to login.
                                    </p>
                                </div>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary py-2 fw-semibold">
                                    <i class="bi bi-person-plus me-2"></i>
                                    Register Account
                                </button>
                            </div>

                        </form>
                        <p class="text-center text-muted small mt-3 mb-0">
                            Already registered?
                            <a href="{{ route('resident.login') }}" class="text-decoration-none fw-semibold">
                                Login here
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>