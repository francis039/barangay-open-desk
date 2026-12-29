<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Document | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg"  href="{{ asset('images/brgy_logo/Bagacay logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"   rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
        <main class="flex-grow-1 min-vh-100">
            <nav class="navbar navbar-expand bg-white shadow-sm px-3 px-lg-4 py-3">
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
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-9 col-xxl-8">
                        <div class="mb-4">
                            <h1 class="h2 fw-bold mb-2">
                                Request a Barangay Document
                            </h1>
                            <p class="text-secondary mb-0">
                                Submit a request for review by the barangay office.
                                You can monitor its status through My Requests.
                            </p>
                        </div>
                       @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                Please review the highlighted fields and submit
                                the form again.
                            </div>
                        @endif
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4 p-md-5">
                                <form method="POST"
                                    action="{{ route('resident.requests.store') }}">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="document_type"
                                            class="form-label fw-semibold">
                                            Document Type
                                        </label>
                                        <select
                                            id="document_type"
                                            name="document_type"
                                            class="form-select @error('document_type') is-invalid @enderror"
                                            required>
                                            <option value="">
                                                Choose a document
                                            </option>
                                            @foreach ($documentTypes as $documentType)
                                                <option
                                                    value="{{ $documentType }}"
                                                    @selected(old('document_type') === $documentType)>
                                                    {{ $documentType }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('document_type')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="purpose"
                                            class="form-label fw-semibold">
                                            Purpose of Request
                                        </label>
                                        <textarea
                                            id="purpose"
                                            name="purpose"
                                            rows="4"
                                            maxlength="2000"
                                            class="form-control @error('purpose') is-invalid @enderror"
                                            placeholder="Briefly explain where or why you will use this document."
                                            required>{{ old('purpose') }}</textarea>
                                        <div class="form-text">
                                            For a Certificate of Indigency,
                                            mention the purpose (for example,
                                            medical or educational assistance).
                                        </div>
                                        @error('purpose')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="alert alert-primary-subtle border-0 rounded-3 small"
                                        role="note">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Requests are initially marked Pending
                                        while staff review them. Bring a valid ID
                                        when visiting the barangay hall.
                                        Any applicable fees and release time
                                        should be confirmed with barangay staff.
                                        Do not send payment through this form.
                                    </div>
                                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                                        <a href="{{ route('resident.dashboard') }}"
                                            class="btn btn-light px-4">
                                            Cancel
                                        </a>
                                        <button type="submit"
                                            class="btn btn-primary px-4">
                                            <i class="bi bi-send me-2"></i>
                                            Submit Request
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>
