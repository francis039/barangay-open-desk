<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Announcements | Barangay Bagacay</title>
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

                </div>
            </nav>

            <div class="container py-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <div>
                        <h3 class="fw-bold mb-1">Manage Announcements</h3>
                        <p class="text-muted mb-0">
                            Create and manage barangay announcements.
                        </p>
                    </div>

                    <a href="{{ route('admin.announcements.create') }}"
                        class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        New Announcement
                    </a>

                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Title</th>
                                        <th>Category</th>
                                        <th>Date Created</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($announcements as $announcement)

                                        <tr>
                                            <td class="ps-3 fw-semibold">
                                                {{ $announcement->title }}
                                            </td>

                                            <td>
                                                {{ $announcement->category }}
                                            </td>

                                            <td>
                                                {{ $announcement->created_at->format('M d, Y') }}
                                            </td>

                                            <td>
                                                @if ($announcement->is_published)
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-secondary">Draft</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                                </a>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-megaphone fs-2 d-block mb-2"></i>
                                                No announcements found.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('admin.partials.mobile-navigation')

</body>
</html>