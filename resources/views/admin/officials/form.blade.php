<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $official->exists ? 'Edit Official' : 'Add Official' }} | Barangay Bagacay</title>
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

                    <a href="{{ route('admin.officials.index') }}" class="btn btn-light btn-sm d-none d-sm-inline-flex">
                        Back to Officials
                    </a>
                </div>
            </nav>

            <main class="container py-4">
                <div class="mb-4">
                    <h1 class="h3 fw-bold">{{ $official->exists ? 'Edit Official Profile' : 'Add Official Profile' }}</h1>
                    <p class="text-muted mb-0">Name, position, and photo appear in the public Officials section.</p>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <form method="POST"
                            action="{{ $official->exists ? route('admin.officials.update', $official) : route('admin.officials.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            @if ($official->exists)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Full name</label>
                                <input id="name"
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $official->name) }}"
                                    maxlength="255"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="position" class="form-label fw-semibold">Position</label>
                                <input id="position"
                                    type="text"
                                    name="position"
                                    class="form-control @error('position') is-invalid @enderror"
                                    value="{{ old('position', $official->position) }}"
                                    maxlength="255"
                                    placeholder="For example, Punong Barangay"
                                    required>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if ($official->image)
                                <div class="mb-3">
                                    <p class="form-label fw-semibold">Current photo</p>
                                    <img src="{{ $official->imageUrl() }}"
                                        alt="{{ $official->name }}"
                                        class="rounded-circle object-fit-cover border"
                                        width="120"
                                        height="120">
                                </div>
                            @endif

                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">
                                    {{ $official->image ? 'Replace photo' : 'Photo' }}
                                </label>
                                <input id="image"
                                    type="file"
                                    name="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">Optional. JPG, PNG, or WEBP, up to 2MB.</div>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i>
                                    {{ $official->exists ? 'Save Changes' : 'Create Profile' }}
                                </button>
                                <a href="{{ route('admin.officials.index') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @include('admin.partials.mobile-navigation')
</body>

</html>
