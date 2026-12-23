<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Officials | Barangay Bagacay</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brgy_logo/Bagacay%20logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
                <i class="bi bi-buildings me-2"></i>
                Barangay Bagacay Admin
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <main class="container py-4">

        <a href="{{ route('admin.dashboard') }}" class="btn btn-link px-0 mt-3">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
        
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Manage Officials</h1>
                <p class="text-muted mb-0">Profiles here are shown in the public Officials section.</p>
            </div>

            <a href="{{ route('admin.officials.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Official
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Photo</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($officials as $official)
                            <tr>
                                <td class="ps-3">
                                    @if ($official->image)
                                        <img src="{{ $official->imageUrl() }}"
                                            alt="{{ $official->name }}"
                                            class="rounded-circle object-fit-cover"
                                            width="56"
                                            height="56">
                                    @else
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary"
                                            style="width: 56px; height: 56px;">
                                            <i class="bi bi-person fs-4" aria-hidden="true"></i>
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $official->name }}</td>
                                <td>{{ $official->position }}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.officials.edit', $official) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                        <form method="POST"
                                            action="{{ route('admin.officials.destroy', $official) }}"
                                            onsubmit="return confirm('Delete this official profile?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No official profiles have been added.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>
