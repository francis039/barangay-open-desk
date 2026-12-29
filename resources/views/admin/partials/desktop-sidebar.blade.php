<aside class="d-none d-lg-flex flex-column flex-shrink-0 bg-primary text-white p-3 position-sticky top-0 align-self-start vh-100 overflow-y-auto"
    style="width: 250px;"
    aria-label="Admin navigation">
    <div class="mb-4 pb-3 border-bottom border-light">
        <h5 class="fw-bold mb-1">
            <i class="bi bi-building me-2" aria-hidden="true"></i>
            Barangay Bagacay
        </h5>
        <small class="text-white-50">Admin Panel</small>
    </div>

    @include('admin.partials.navigation-links')

    <div class="mt-auto pt-4">
        <hr class="border-light">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100 text-start">
                <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>
                Logout
            </button>
        </form>
    </div>
</aside>
