<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123a66">
    <meta property="og:title" content="All Announcements | Barangay Bagacay">
    <meta property="og:description" content="News, activities, and important updates from Barangay Bagacay.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('announcements.index') }}">
    <meta property="og:image" content="{{ asset('images/officials/pro1.jpg') }}">
    <meta property="og:image:alt" content="Barangay Bagacay official">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="All Announcements | Barangay Bagacay">
    <meta name="twitter:description" content="News, activities, and important updates from Barangay Bagacay.">
    <meta name="twitter:image" content="{{ asset('images/officials/pro1.jpg') }}">
    <title>All Announcements | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
                <i class="bi bi-buildings-fill me-2"></i>Barangay Bagacay
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Back to Home
            </a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="mb-4">
            <span class="text-primary fw-semibold text-uppercase small">Stay Updated</span>
            <h1 class="display-5 fw-bold text-dark mt-2 mb-2">All Announcements</h1>
            <p class="text-secondary lead mb-0">
                News, activities, and important updates from Barangay Bagacay.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($announcements as $announcement)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        @if ($announcement->image)
                            <img
                                src="{{ route('uploads.show', ['collection' => 'announcements', 'filename' => basename($announcement->image)]) }}"
                                class="card-img-top object-fit-cover"
                                alt="{{ $announcement->title }}"
                                height="220">
                        @else
                            <div class="bg-white d-flex align-items-center justify-content-center"
                                style="height: 220px;">
                                <i class="bi bi-megaphone text-primary display-3"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                    {{ $announcement->category }}
                                </span>
                                <small class="text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $announcement->created_at->format('F d, Y') }}
                                </small>
                            </div>

                            <h2 class="h5 fw-bold text-dark mb-3">{{ $announcement->title }}</h2>
                            <p class="text-secondary mb-0">
                                {{ \Illuminate\Support\Str::limit($announcement->description, 150) }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center bg-white rounded-4 py-5">
                        <i class="bi bi-megaphone text-secondary display-3"></i>
                        <h2 class="h5 fw-bold mt-3">No Announcements Yet</h2>
                        <p class="text-muted mb-0">
                            Please check back later for the latest barangay updates.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </main>
</body>

</html>
