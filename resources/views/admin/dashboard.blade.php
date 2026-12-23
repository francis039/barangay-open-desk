<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="d-flex min-vh-100">
        <aside class="offcanvas-lg offcanvas-start bg-primary text-white border-0"
            tabindex="-1"
            id="adminSidebar"
            aria-labelledby="adminSidebarLabel"
            style="width: 250px;">

            <div class="offcanvas-header d-lg-none border-bottom border-light">
                <h5 class="offcanvas-title fw-bold" id="adminSidebarLabel">
                    <i class="bi bi-building me-2"></i>
                    Barangay Bagacay
                </h5>

                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#adminSidebar"
                    aria-label="Close">
                </button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="mb-4 pb-3 border-bottom border-light d-none d-lg-block">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-building me-2"></i>
                        Barangay Bagacay
                    </h5>

                    <small class="text-white-50">Admin Panel</small>
                </div>

                <div class="mb-4 d-lg-none">
                    <small class="text-white-50">Admin Panel</small>
                </div>
                <p class="text-white-50 small fw-bold text-uppercase">
                    Main Menu
                </p>

                <ul class="nav nav-pills flex-column gap-2">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link text-white active">
                            <i class="bi bi-house-door me-2"></i>
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.announcements.index') }}"
                            class="nav-link text-white">
                            <i class="bi bi-megaphone me-2"></i>
                            Manage Announcements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.officials.index') }}"
                            class="nav-link text-white">
                            <i class="bi bi-people me-2"></i>
                            Manage Officials
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.residents.index') }}"
                            class="nav-link text-white">
                            <i class="bi bi-person-vcard me-2"></i>
                            Registered Residents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.document-requests.index') }}"
                            class="nav-link text-white">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Document Requests
                        </a>
                    </li>
                </ul>
                <div class="mt-auto pt-4">
                    <hr class="border-light">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="btn btn-outline-light w-100 text-start">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <main class="flex-grow-1 min-vw-0">
            <nav class="navbar bg-white shadow-sm px-3 px-md-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-primary d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="navbar-brand fw-bold mb-0 fs-6 fs-md-5">
                        Admin Dashboard
                    </span>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-person-circle me-1"></i>

                    <span class="d-none d-sm-inline">
                        {{ Auth::guard('admin')->user()->name }}
                    </span>
                </div>
            </nav>
            <div class="container-fluid p-3 p-md-4 p-xl-5">
                <div class="mb-4">
                    <h2 class="fw-bold fs-3">
                        Welcome, {{ Auth::guard('admin')->user()->name }}!
                    </h2>
                </div>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                        </button>
                    </div>
                @endif
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-3 p-md-4">
                        <h5 class="fw-bold">
                            <i class="bi bi-speedometer2 text-primary me-2"></i>
                            Admin Dashboard
                        </h5>
                        <p class="text-muted mb-0">
                            Manage your barangay website and its information here.
                        </p>
                    </div>
                </div>
                <div class="row g-3 g-md-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <p class="text-muted mb-1 small">
                                            Registered Residents
                                        </p>
                                        <h2 class="fw-bold mb-0">
                                            {{ $totalResidents }}
                                        </h2>
                                    </div>
                                    <i class="bi bi-people fs-1 text-success"></i>
                                </div>
                                <a href="{{ route('admin.residents.index') }}" class="small text-decoration-none">
                                    View resident profiles <i class="bi bi-arrow-right"></i>
                                </a>
                                <small class="text-muted">
                                    Approved resident accounts
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <p class="text-muted mb-1 small">
                                            Pending Resident Registrations
                                        </p>
                                        <h2 class="fw-bold mb-0">
                                            {{ $pendingResidentRegistrations }}
                                        </h2>
                                    </div>
                                    <i class="bi bi-person-plus fs-1 text-warning"></i>
                                </div>
                                <small class="text-muted">
                                    Waiting for account approval
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <p class="text-muted mb-1 small">
                                            Total Announcements
                                        </p>
                                        <h2 class="fw-bold mb-0">
                                            {{ $totalAnnouncements }}
                                        </h2>
                                    </div>
                                    <i class="bi bi-megaphone fs-1 text-primary"></i>
                                </div>
                                <small class="text-muted">
                                    All announcements created
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <p class="text-muted mb-1 small">Pending Document Requests</p>
                                        <h2 class="fw-bold mb-0">{{ $pendingDocumentRequests }}</h2>
                                    </div>
                                    <i class="bi bi-file-earmark-text fs-1 text-warning"></i>
                                </div>
                                <a href="{{ route('admin.document-requests.index') }}" class="small text-decoration-none">
                                    Review resident requests <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-person-plus text-warning me-2"></i>
                                New Resident Requests
                            </h5>
                            <span class="badge bg-warning text-dark">
                                {{ $pendingResidentRegistrations }} Pending
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @forelse ($pendingResidents as $resident)
                            <div class="p-3 border-bottom">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                    <div class="min-w-0">
                                        <h6 class="fw-bold mb-1">
                                            {{ $resident->full_name }}
                                        </h6>
                                        <small class="text-muted d-block text-break">
                                            <i class="bi bi-envelope me-1"></i>
                                            {{ $resident->email }}
                                        </small>
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $resident->address }}
                                        </small>
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-calendar me-1"></i>
                                            Registered {{ $resident->created_at->format('F d, Y') }}
                                        </small>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                        <form method="POST"
                                            action="{{ route('admin.residents.approve', $resident->id) }}"
                                            onsubmit="return confirm('Are you sure you want to approve this resident?');">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Approve
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-check-circle fs-1 text-success"></i>
                                <h6 class="fw-bold mt-3">
                                    No Pending Requests
                                </h6>
                                <p class="text-muted small mb-0">
                                    There are currently no resident registrations waiting for approval.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-4 mb-4">
                    <div class="card-header bg-white p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Recent Document Requests
                            </h5>
                            <a href="{{ route('admin.document-requests.index') }}" class="btn btn-sm btn-outline-primary">
                                Manage Requests
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @forelse ($recentDocumentRequests as $documentRequest)
                            <div class="p-3 border-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                                <div class="min-w-0">
                                    <h6 class="fw-bold mb-1">{{ $documentRequest->document_type ?: 'Document request' }}</h6>
                                    <small class="text-muted d-block">
                                        {{ $documentRequest->resident?->full_name ?? 'Former resident' }}
                                        &bull; {{ $documentRequest->created_at->format('M d, Y') }}
                                    </small>
                                    <p class="text-muted small mt-2 mb-0">
                                        {{ \Illuminate\Support\Str::limit($documentRequest->purpose ?? '', 120) }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <x-document-request-status :status="$documentRequest->status" />
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 px-3">
                                <p class="text-muted small mb-0">No document requests have been submitted yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-4 mb-4">
                    <div class="card-header bg-white p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-megaphone text-primary me-2"></i>
                                Recent Announcements
                            </h5>
                            <a href="{{ route('admin.announcements.index') }}"
                                class="btn btn-sm btn-outline-primary">
                                View All
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @forelse ($recentAnnouncements as $announcement)
                            <div class="p-3 border-bottom">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2">
                                    <div class="min-w-0">
                                        <h6 class="fw-bold mb-1">
                                            {{ $announcement->title }}
                                        </h6>
                                        <small class="text-muted">
                                            {{ $announcement->category }}
                                            &bull;
                                            {{ $announcement->created_at->format('F d, Y') }}
                                        </small>
                                        <p class="text-muted small mt-2 mb-0">
                                            {{ \Illuminate\Support\Str::limit($announcement->description, 120) }}
                                        </p>
                                    </div>
                                    <div>
                                        @if ($announcement->is_published)
                                            <span class="badge bg-success">
                                                Published
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Draft
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-megaphone fs-1 text-muted"></i>
                                <h6 class="fw-bold mt-3">
                                    No Announcements Yet
                                </h6>
                                <p class="text-muted small">
                                    You haven't created any announcements.
                                </p>
                                <a href="{{ route('admin.announcements.create') }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Create Announcement
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>