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

            <main class="container py-4">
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

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <p class="mb-1">The availability update could not be saved. Review the highlighted fields.</p>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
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
                                    @php($availabilityPrefix = 'availability.'.$official->getKey())
                                    @php($availabilityIsConfirmed = $official->availability?->isConfirmed() ?? false)
                                    @php($selectedAvailabilityStatus = $availabilityIsConfirmed ? $official->availability->status->value : null)
                                    @php($selectedExpectedReturn = $availabilityIsConfirmed && $official->availability->status === \App\Enums\OfficialAvailabilityStatus::CurrentlyOut ? $official->availability->expected_return?->format('Y-m-d\TH:i') : null)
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
                                            <div class="d-flex flex-wrap justify-content-end gap-2">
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
                                            <details class="mt-2 text-start">
                                                <summary class="btn btn-outline-secondary btn-sm">
                                                    <i class="bi bi-clock-history me-1" aria-hidden="true"></i>
                                                    Manage availability
                                                </summary>
                                                <form method="POST"
                                                    action="{{ route('admin.officials.availability.update', $official) }}"
                                                    class="mt-2 rounded border bg-light p-3"
                                                    data-availability-form>
                                                    @csrf
                                                    @method('PUT')

                                                    <p class="small text-secondary mb-3">
                                                        Current status:
                                                        @if ($official->availability?->isConfirmed())
                                                            <span class="fw-semibold">{{ $official->availability->status->label() }}</span>
                                                        @else
                                                            <span class="fw-semibold">Status Unconfirmed</span>
                                                        @endif
                                                    </p>

                                                    <div class="mb-3">
                                                        <label for="availability-status-{{ $official->id }}" class="form-label small fw-semibold">
                                                            Availability status
                                                        </label>
                                                        <select id="availability-status-{{ $official->id }}"
                                                            name="availability[{{ $official->id }}][status]"
                                                            class="form-select form-select-sm @error($availabilityPrefix.'.status') is-invalid @enderror"
                                                            data-availability-status
                                                            required>
                                                            <option value="" @selected(old($availabilityPrefix.'.status', $selectedAvailabilityStatus) === null)>
                                                                Select a status
                                                            </option>
                                                            @foreach ($availabilityStatuses as $availabilityStatus)
                                                                <option value="{{ $availabilityStatus->value }}"
                                                                    @selected(old($availabilityPrefix.'.status', $selectedAvailabilityStatus) === $availabilityStatus->value)>
                                                                    {{ $availabilityStatus->label() }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error($availabilityPrefix.'.status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="availability-remarks-{{ $official->id }}" class="form-label small fw-semibold">
                                                            Remarks <span class="fw-normal text-secondary">(optional)</span>
                                                        </label>
                                                        <textarea id="availability-remarks-{{ $official->id }}"
                                                            name="availability[{{ $official->id }}][remarks]"
                                                            rows="2"
                                                            maxlength="1000"
                                                            class="form-control form-control-sm @error($availabilityPrefix.'.remarks') is-invalid @enderror"
                                                            placeholder="Add a short explanation">{{ old($availabilityPrefix.'.remarks', $official->availability?->remarks) }}</textarea>
                                                        @error($availabilityPrefix.'.remarks')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="availability-return-{{ $official->id }}" class="form-label small fw-semibold">
                                                            Expected return <span class="fw-normal text-secondary">(required when Currently Out)</span>
                                                        </label>
                                                        <input id="availability-return-{{ $official->id }}"
                                                            type="datetime-local"
                                                            name="availability[{{ $official->id }}][expected_return]"
                                                            value="{{ old($availabilityPrefix.'.expected_return', $selectedExpectedReturn) }}"
                                                            class="form-control form-control-sm @error($availabilityPrefix.'.expected_return') is-invalid @enderror"
                                                            data-expected-return>
                                                        @error($availabilityPrefix.'.expected_return')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <button type="submit" class="btn btn-primary btn-sm" data-submit-button>
                                                        <span class="spinner-border spinner-border-sm me-1 d-none"
                                                            aria-hidden="true"
                                                            data-submit-spinner></span>
                                                        <span data-submit-label>Save and publish</span>
                                                    </button>
                                                </form>
                                            </details>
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
        </div>
    </div>

    @include('admin.partials.mobile-navigation')
    <script>
        document.querySelectorAll('[data-availability-form]').forEach((form) => {
            const statusSelect = form.querySelector('[data-availability-status]');
            const expectedReturn = form.querySelector('[data-expected-return]');

            if (statusSelect && expectedReturn) {
                const updateExpectedReturnRequirement = () => {
                    expectedReturn.required = statusSelect.value === 'currently_out';
                };

                statusSelect.addEventListener('change', updateExpectedReturnRequirement);
                updateExpectedReturnRequirement();
            }

            form.addEventListener('submit', () => {
                const button = form.querySelector('[data-submit-button]');
                const spinner = button?.querySelector('[data-submit-spinner]');
                const label = button?.querySelector('[data-submit-label]');

                if (button && spinner && label) {
                    button.disabled = true;
                    spinner.classList.remove('d-none');
                    label.textContent = 'Saving...';
                }
            });
        });
    </script>
</body>

</html>
