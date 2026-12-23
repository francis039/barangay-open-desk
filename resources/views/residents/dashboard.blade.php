
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resident Dashboard | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<div class="d-flex min-vh-100">
    <aside class="offcanvas-lg offcanvas-start bg-dark text-white border-0"
        tabindex="-1"
        id="residentSidebar"
        aria-labelledby="residentSidebarLabel"
        style="width: 250px;">
        <div class="offcanvas-header d-lg-none border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="residentSidebarLabel">Barangay Bagacay</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                data-bs-target="#residentSidebar" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-3">
            <div class="mb-4 pb-3 border-bottom border-secondary d-none d-lg-block">
                <h5 class="fw-bold mb-1">Barangay Bagacay</h5>
                <small class="text-white-50">Resident Portal</small>
            </div>

        <div class="mb-4">
            <small class="text-secondary">MENU</small>

            <a href="{{ route('resident.dashboard') }}"
               class="d-block text-white text-decoration-none bg-primary rounded p-2 mt-2">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('resident.requests.create') }}"
               class="d-block text-white text-decoration-none p-2 mt-2">
                <i class="bi bi-file-earmark-plus me-2"></i> Request Document
            </a>

            <a href="{{ route('resident.requests.index') }}"
               class="d-block text-white text-decoration-none p-2 mt-2">
                <i class="bi bi-folder me-2"></i> My Requests
            </a>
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

    <main class="flex-grow-1 p-3 p-md-4" style="min-width: 0;">
        <nav class="navbar bg-white rounded-3 shadow-sm px-3 mb-4 d-lg-none">
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#residentSidebar" aria-controls="residentSidebar">
                <i class="bi bi-list"></i>
                <span class="visually-hidden">Open resident navigation</span>
            </button>
            <span class="navbar-brand fw-semibold fs-6 mb-0">Resident Portal</span>
        </nav>

        <!-- Header -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Resident Dashboard</h3>
                <p class="text-secondary mb-0">
                    Welcome back, {{ $resident->full_name }}!
                </p>
            </div>

            <a href="{{ route('resident.requests.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Request Document
            </a>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-files fs-4"></i>
                        </div>

                        <h3 class="fw-bold">{{ $totalRequests }}</h3>
                        <p class="text-secondary mb-0">Total Requests</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-clock fs-4"></i>
                        </div>

                        <h3 class="fw-bold">{{ $pendingRequests }}</h3>
                        <p class="text-secondary mb-0">Pending Requests</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-arrow-repeat fs-4"></i>
                        </div>

                        <h3 class="fw-bold">{{ $processingRequests }}</h3>
                        <p class="text-secondary mb-0">Processing Requests</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>

                        <h3 class="fw-bold">{{ $readyForPickupRequests }}</h3>
                        <p class="text-secondary mb-0">Ready for Pickup</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>

                        <h3 class="fw-bold">{{ $completedRequests }}</h3>
                        <p class="text-secondary mb-0">Released Requests</p>
                    </div>
                </div>
            </div>

        </div>
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Document Requests</h5>

                <a href="{{ route('resident.requests.index') }}"
                   class="text-decoration-none">
                    View All
                </a>
            </div>

            <div class="card-body p-0">

                @if($recentRequests->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Document</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                    <th>Date Requested</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($recentRequests as $request)

                                    <tr>
                                        <td class="ps-3 fw-semibold">
                                            {{ $request->document_type }}
                                        </td>

                                        <td>
                                            {{ $request->purpose }}
                                        </td>

                                        <td>
                                            <x-document-request-status :status="$request->status" />
                                        </td>

                                        <td>
                                            {{ $request->created_at->format('M d, Y') }}
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="text-center py-5">
                        <i class="bi bi-folder2-open display-4 text-secondary"></i>

                        <h5 class="mt-3">No Document Requests Yet</h5>

                        <p class="text-secondary">
                            You haven't submitted any document requests.
                        </p>

                        <a href="{{ route('resident.requests.create') }}"
                           class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Submit Your First Request
                        </a>
                    </div>

                @endif

            </div>
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
