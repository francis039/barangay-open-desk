<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Document Requests | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <div class="d-flex min-vh-100">
        <aside class="offcanvas-lg offcanvas-start bg-dark text-white border-0 flex-shrink-0"
            tabindex="-1"
            id="residentSidebar"
            aria-labelledby="residentSidebarLabel"
            style="width: 250px;">
            <div class="offcanvas-header d-lg-none border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold" id="residentSidebarLabel">
                    Barangay Bagacay
                </h5>
                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#residentSidebar"
                    aria-label="Close">
                </button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="mb-4 pb-3 border-bottom border-secondary d-none d-lg-block">
                    <h5 class="fw-bold mb-1">Barangay Bagacay</h5>
                    <small class="text-white-50">Resident Portal</small>
                </div>
                <div class="mb-4">
                    @include('residents.NavigationBar.navigationLink')
                </div>
                <div class="mt-auto">
                    <hr class="border-secondary">
                    <form action="{{ route('resident.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <main class="flex-grow-1 min-vh-100" style="min-width: 0;">
            <nav class="navbar bg-white shadow-sm px-3 px-lg-4 py-3">
                <div class="container-fluid">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-secondary d-lg-none"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#residentSidebar"
                            aria-controls="residentSidebar">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <a href="{{ route('resident.dashboard') }}"
                            class="navbar-brand fw-bold text-primary mb-0">
                            <i class="bi bi-buildings-fill me-2"></i>
                            Barangay Bagacay
                        </a>
                    </div>
                </div>
            </nav>
            <div class="container-fluid px-3 px-lg-4 py-4 py-lg-5">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
                    <div>
                        <p class="text-primary fw-semibold text-uppercase small mb-2">
                            Resident Portal
                        </p>
                        <h1 class="h2 fw-bold mb-1">
                            My Document Requests
                        </h1>
                        <p class="text-secondary mb-0">
                            Review your submissions and see the latest status
                            from the barangay office.
                        </p>
                    </div>
                    <a href="{{ route('resident.requests.create') }}"
                        class="btn btn-primary flex-shrink-0">
                        <i class="bi bi-plus-circle me-1"></i>
                        New Request
                    </a>
                </div>
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if ($requests->count())
                    <div class="d-flex flex-column gap-3">
                        @foreach ($requests as $documentRequest)
                            <article class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <h2 class="h5 fw-bold mb-0">
                                                    {{ $documentRequest->document_type }}
                                                </h2>
                                                <x-document-request-status
                                                    :status="$documentRequest->status" />
                                            </div>
                                            <p class="text-secondary mb-3">
                                                {{ $documentRequest->purpose }}
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                Submitted
                                                {{ $documentRequest->created_at->format('M d, Y') }}
                                            </small>
                                        </div>
                                        @if ($documentRequest->admin_remarks)
                                            <div class="bg-light rounded-3 p-3 small"
                                                style="max-width: 350px;">
                                                <span class="fw-semibold d-block mb-1">
                                                    <i class="bi bi-chat-left-text me-1"></i>
                                                    Barangay Office Note
                                                </span>
                                                {{ $documentRequest->admin_remarks }}
                                            </div>
                                        @endif
                                    </div>
                                    @if ($documentRequest->status === \App\Models\DocumentRequest::STATUS_READY_FOR_PICKUP)
                                        <div class="alert alert-success small mt-3 mb-0">
                                            <i class="bi bi-check-circle-fill me-2"></i>
                                            Your document is ready. Please coordinate
                                            with the barangay hall and bring a valid ID
                                            for pickup.
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        {{ $requests->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center py-5 px-4">
                            <i class="bi bi-folder2-open display-4 text-secondary"></i>
                            <h2 class="h5 fw-bold mt-3">
                                No requests yet
                            </h2>
                            <p class="text-secondary">
                                When you submit a barangay document request,
                                it will appear here.
                            </p>
                            <a href="{{ route('resident.requests.create') }}"
                                class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Submit a Request
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
