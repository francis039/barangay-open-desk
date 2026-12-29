<div class="offcanvas offcanvas-start bg-primary text-white"
    tabindex="-1"
    id="adminMobileNavigation"
    aria-labelledby="adminMobileNavigationLabel">
    <div class="offcanvas-header border-bottom border-light">
        <h5 class="offcanvas-title fw-bold" id="adminMobileNavigationLabel">
            <i class="bi bi-building me-2" aria-hidden="true"></i>
            Barangay Bagacay
        </h5>
        <button type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
            aria-label="Close admin menu">
        </button>
    </div>

    <div class="offcanvas-body d-flex flex-column p-3">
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
