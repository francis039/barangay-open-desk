<div>
    <!-- Simplicity is the ultimate sophistication. - Leonardo da Vinci -->
</div>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Requests | Barangay Admin</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <div class="d-flex min-vh-100">
        @include('admin.partials.desktop-sidebar')

        <div class="flex-grow-1 min-vw-0">
            <nav class="navbar bg-white shadow-sm">
                <div class="container">
                    <button class="btn btn-outline-primary d-lg-none me-2"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminMobileNavigation"
                        aria-controls="adminMobileNavigation"
                        aria-label="Open admin menu">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold text-primary">
                        <i class="bi bi-buildings-fill me-2"></i>Barangay Admin
                    </a>
                </div>
            </nav>

            <main class="container py-5">
                <div class="mb-4">
                    <p class="text-primary fw-semibold text-uppercase small mb-2">Staff Review</p>
                    <h1 class="h2 fw-bold mb-1">Resident Document Requests</h1>
                    <p class="text-secondary mb-0">Review each request and update its status for the resident.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Please check the status and any required office note below.
                    </div>
                @endif

                @forelse ($documentRequests as $documentRequest)
                    @php($fieldPrefix = 'document_requests.'.$documentRequest->getKey())
                    <article class="card border-0 shadow-sm mb-3">
                        <div class="card-body p-4">
                            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <h2 class="h5 fw-bold mb-0">{{ $documentRequest->document_type ?: 'Document request' }}</h2>
                                        <x-document-request-status :status="$documentRequest->status" />
                                    </div>
                                    <p class="mb-1">
                                        <span class="fw-semibold">{{ $documentRequest->resident?->full_name ?? 'Former resident' }}</span>
                                        @if ($documentRequest->resident?->email)
                                            <span class="text-secondary"> · {{ $documentRequest->resident->email }}</span>
                                        @endif
                                    </p>
                                    <p class="text-secondary mb-1">{{ $documentRequest->purpose ?: 'No purpose provided.' }}</p>
                                    <small class="text-muted">Submitted {{ $documentRequest->created_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.document-requests.update-status', $documentRequest) }}">
                                @csrf
                                @method('PATCH')
                                <div class="row g-3 align-items-end">
                                    <div class="col-12 col-md-4">
                                        <label for="status-{{ $documentRequest->id }}" class="form-label small fw-semibold">Update status</label>
                                        <select
                                            id="status-{{ $documentRequest->id }}"
                                            name="document_requests[{{ $documentRequest->id }}][status]"
                                            class="form-select @error($fieldPrefix.'.status') is-invalid @enderror"
                                            required
                                        >
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}" @selected(old($fieldPrefix.'.status', $documentRequest->status) === $status)>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error($fieldPrefix.'.status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="remarks-{{ $documentRequest->id }}" class="form-label small fw-semibold">Office note <span class="text-muted fw-normal">(required if rejected)</span></label>
                                        <input
                                            id="remarks-{{ $documentRequest->id }}"
                                            type="text"
                                            name="document_requests[{{ $documentRequest->id }}][admin_remarks]"
                                            value="{{ old($fieldPrefix.'.admin_remarks', $documentRequest->admin_remarks) }}"
                                            maxlength="1000"
                                            class="form-control @error($fieldPrefix.'.admin_remarks') is-invalid @enderror"
                                            placeholder="Optional update for the resident"
                                        >
                                        @error($fieldPrefix.'.admin_remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-2 d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-1"></i>Save
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox display-4 text-secondary"></i>
                            <h2 class="h5 fw-bold mt-3">No document requests</h2>
                            <p class="text-secondary mb-0">Resident submissions will appear here for staff review.</p>
                        </div>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $documentRequests->links('pagination::bootstrap-5') }}
                </div>
            </main>
        </div>
    </div>

    @include('admin.partials.mobile-navigation')
</body>

</html>
