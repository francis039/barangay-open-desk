<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Document | Barangay Bagacay</title>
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
            <a href="{{ route('resident.requests.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-folder me-1"></i>My Requests
            </a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="mb-4">
                    <a href="{{ route('resident.dashboard') }}" class="small text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Back to dashboard
                    </a>
                    <h1 class="h2 fw-bold mt-3 mb-2">Request a Barangay Document</h1>
                    <p class="text-secondary mb-0">
                        Submit a request for review by the barangay office. You can check its status from My Requests.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Please review the highlighted fields and submit the form again.
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('resident.requests.store') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="document_type" class="form-label fw-semibold">Document type</label>
                                <select
                                    id="document_type"
                                    name="document_type"
                                    class="form-select @error('document_type') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Choose a document</option>
                                    @foreach ($documentTypes as $documentType)
                                        <option value="{{ $documentType }}" @selected(old('document_type') === $documentType)>
                                            {{ $documentType }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('document_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="purpose" class="form-label fw-semibold">Purpose of request</label>
                                <textarea
                                    id="purpose"
                                    name="purpose"
                                    rows="4"
                                    maxlength="2000"
                                    class="form-control @error('purpose') is-invalid @enderror"
                                    placeholder="Briefly explain where or why you will use this document."
                                    required
                                >{{ old('purpose') }}</textarea>
                                <div class="form-text">
                                    For a Certificate of Indigency, mention the purpose (for example, medical or educational assistance).
                                </div>
                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-primary-subtle border-0 small" role="note">
                                <i class="bi bi-info-circle me-1"></i>
                                Requests are initially marked Pending while staff review them. Bring a valid ID when visiting the barangay hall. Any applicable fees and release time should be confirmed with barangay staff; do not send payment through this form.
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                                <a href="{{ route('resident.dashboard') }}" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-send me-2"></i>Submit Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
