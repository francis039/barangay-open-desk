<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $announcement->exists ? 'Edit' : 'Create' }} Announcement | Barangay Bagacay</title>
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

                    <a href="{{ route('admin.announcements.index') }}"
                        class="btn btn-light btn-sm d-none d-sm-inline-flex">
                        Back to Announcements
                    </a>
                </div>
            </nav>

            <div class="container py-4">

                <div class="mb-4">
                    <h3 class="fw-bold">{{ $announcement->exists ? 'Edit' : 'Create' }} Announcement</h3>
                    <p class="text-muted mb-0">
                        {{ $announcement->exists ? 'Update the announcement details for residents.' : 'Publish important updates and information for residents.' }}
                    </p>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <form method="POST"
                            action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
                            enctype="multipart/form-data">

                            @csrf
                            @if ($announcement->exists)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Announcement Title
                                </label>

                                <input type="text"
                                    name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $announcement->title) }}"
                                    placeholder="Enter announcement title"
                                    required>

                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Category
                                </label>

                                <select name="category"
                                    class="form-select @error('category') is-invalid @enderror"
                                    required>

                                    <option value="">Select Category</option>

                                    <option value="Community Activity"
                                        {{ old('category', $announcement->category) == 'Community Activity' ? 'selected' : '' }}>
                                        Community Activity
                                    </option>

                                    <option value="Public Notice"
                                        {{ old('category', $announcement->category) == 'Public Notice' ? 'selected' : '' }}>
                                        Public Notice
                                    </option>

                                    <option value="Health Program"
                                        {{ old('category', $announcement->category) == 'Health Program' ? 'selected' : '' }}>
                                        Health Program
                                    </option>

                                    <option value="Emergency Advisory"
                                        {{ old('category', $announcement->category) == 'Emergency Advisory' ? 'selected' : '' }}>
                                        Emergency Advisory
                                    </option>

                                    <option value="Other"
                                        {{ old('category', $announcement->category) == 'Other' ? 'selected' : '' }}>
                                        Other
                                    </option>

                                </select>

                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea name="description"
                                    rows="5"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Write your announcement here..."
                                    required>{{ old('description', $announcement->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if ($announcement->image)
                                <div class="mb-3">
                                    <p class="form-label fw-semibold">Current image</p>
                                    <img src="{{ route('uploads.show', ['collection' => 'announcements', 'filename' => basename($announcement->image)]) }}"
                                        alt="{{ $announcement->title }}"
                                        class="rounded border"
                                        width="180">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    {{ $announcement->image ? 'Replace image' : 'Announcement Image' }}
                                </label>

                                <input type="file"
                                    name="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    Optional. JPG, PNG, or WEBP. Maximum 2MB.
                                    @if ($announcement->image)
                                        Leave blank to keep the current image.
                                    @endif
                                </small>

                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Publication Status
                                </label>

                                <select name="is_published" class="form-select" required>
                                    <option value="1" {{ old('is_published', $announcement->is_published ? '1' : '0') == '1' ? 'selected' : '' }}>
                                        Published
                                    </option>

                                    <option value="0" {{ old('is_published', $announcement->is_published ? '1' : '0') === '0' ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                </select>

                                <small class="text-muted">
                                    Only published announcements will appear on the homepage.
                                </small>
                            </div>

                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi {{ $announcement->exists ? 'bi-check-lg' : 'bi-plus-circle' }} me-1"></i>
                                    {{ $announcement->exists ? 'Save Changes' : 'Create Announcement' }}
                                </button>

                                <a href="{{ route('admin.announcements.index') }}"
                                    class="btn btn-outline-secondary">
                                    Cancel
                                </a>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('admin.partials.mobile-navigation')

</body>
</html>