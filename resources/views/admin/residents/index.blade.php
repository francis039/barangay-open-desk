<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Residents | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <div class="d-flex min-vh-100">
        @include('admin.partials.desktop-sidebar')

        <div class="flex-grow-1 min-vw-0">
            <nav class="navbar navbar-dark bg-primary">
                <div class="container">
                    <button class="btn btn-outline-light d-lg-none me-2"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminMobileNavigation"
                        aria-controls="adminMobileNavigation"
                        aria-label="Open admin menu">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
                        <i class="bi bi-buildings me-2"></i>
                        Barangay Bagacay Admin
                    </a>
                </div>
            </nav>

            <main class="container py-4">
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Registered Residents</h1>
                    <p class="text-muted mb-0">Approved resident profiles, eight per page.</p>
                </div>

                <div class="row g-3">
                    @forelse ($residents as $resident)
                        <div class="col-12 col-lg-6">
                            <article class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary flex-shrink-0"
                                                style="width: 48px; height: 48px;">
                                                <i class="bi bi-person fs-4" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <h2 class="h5 fw-bold mb-1 text-break">{{ $resident->full_name }}</h2>
                                                <span class="badge bg-success">{{ $resident->status }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="small">
                                        <p class="mb-2 text-break">
                                            <i class="bi bi-envelope text-muted me-2" aria-hidden="true"></i>
                                            {{ $resident->email }}
                                        </p>
                                        <p class="mb-2">
                                            <i class="bi bi-telephone text-muted me-2" aria-hidden="true"></i>
                                            {{ $resident->contact_number }}
                                        </p>
                                        <p class="mb-2">
                                            <i class="bi bi-calendar text-muted me-2" aria-hidden="true"></i>
                                            {{ $resident->birth_date->format('F j, Y') }}
                                            <span class="text-muted mx-1">&bull;</span>{{ $resident->sex }}
                                        </p>
                                        <p class="mb-0 text-break">
                                            <i class="bi bi-geo-alt text-muted me-2" aria-hidden="true"></i>
                                            {{ $resident->address }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body text-center py-5">
                                    <i class="bi bi-people fs-1 text-muted" aria-hidden="true"></i>
                                    <h2 class="h5 fw-bold mt-3">No registered residents yet</h2>
                                    <p class="text-muted mb-0">Approved resident profiles will appear here.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($residents->hasPages())
                    <div class="mt-4">
                        {{ $residents->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </main>
        </div>
    </div>

    @include('admin.partials.mobile-navigation')
</body>

</html>
