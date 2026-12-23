<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
</div>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Document Requests | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <nav class="navbar bg-white shadow-sm">
        <div class="container">
            <a href="{{ route('resident.dashboard') }}" class="navbar-brand fw-bold text-primary">
                <i class="bi bi-buildings-fill me-2"></i>Barangay Bagacay
            </a>
            <a href="{{ route('resident.dashboard') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-grid me-1"></i>Dashboard
            </a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
            <div>
                <p class="text-primary fw-semibold text-uppercase small mb-2">Resident Portal</p>
                <h1 class="h2 fw-bold mb-1">My Document Requests</h1>
                <p class="text-secondary mb-0">Review your submissions and see the latest status from the barangay office.</p>
            </div>
            <a href="{{ route('resident.requests.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>New Request
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($requests->count())
            <div class="d-flex flex-column gap-3">
                @foreach ($requests as $documentRequest)
                    <article class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <h2 class="h5 fw-bold mb-0">{{ $documentRequest->document_type }}</h2>
                                        <x-document-request-status :status="$documentRequest->status" />
                                    </div>
                                    <p class="text-secondary mb-3">{{ $documentRequest->purpose }}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Submitted {{ $documentRequest->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                                @if ($documentRequest->admin_remarks)
                                    <div class="bg-light rounded-3 p-3 small">
                                        <span class="fw-semibold d-block mb-1">Barangay office note</span>
                                        {{ $documentRequest->admin_remarks }}
                                    </div>
                                @endif
                            </div>
                            @if ($documentRequest->status === \App\Models\DocumentRequest::STATUS_READY_FOR_PICKUP)
                                <div class="alert alert-success small mt-3 mb-0">
                                    Your document is ready. Please coordinate with the barangay hall and bring a valid ID for pickup.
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
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5 px-4">
                    <i class="bi bi-folder2-open display-4 text-secondary"></i>
                    <h2 class="h5 fw-bold mt-3">No requests yet</h2>
                    <p class="text-secondary">When you submit a barangay document request, it will appear here.</p>
                    <a href="{{ route('resident.requests.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Submit a Request
                    </a>
                </div>
            </div>
        @endif
    </main>
</body>

</html>
