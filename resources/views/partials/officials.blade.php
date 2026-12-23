<section class="bg-light py-5" id="officials">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-dark mb-3">
                Meet Our <span class="text-primary">Barangay Officials</span>
            </h2>

            <p class="lead text-secondary mx-auto">
                Get to know the dedicated public servants committed to
                leading and serving the community of Barangay Bagacay.
            </p>

            <div class="d-flex justify-content-center mt-4">
                <div class="bg-primary rounded-pill" style="width: 70px; height: 4px;"></div>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            @forelse ($officials as $official)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
                        <div class="card-body d-flex flex-column align-items-center p-4">
                            @if ($official->image)
                                <img
                                    src="{{ $official->imageUrl() }}"
                                    alt="{{ $official->name }}"
                                    class="rounded-circle border mb-3 object-fit-cover"
                                    width="140"
                                    height="140"
                                    style="width: 140px; height: 140px;"
                                >
                            @else
                                <div class="rounded-circle bg-white border d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 140px; height: 140px;">
                                    <i class="bi bi-person fs-1 text-secondary" aria-hidden="true"></i>
                                </div>
                            @endif

                            <h5 class="fw-bold text-dark mb-2 d-flex align-items-center justify-content-center"
                                style="min-height: 3rem;">
                                {{ $official->name }}
                            </h5>

                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                {{ $official->position }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-secondary">
                    Official profiles will appear here once they are added.
                </div>
            @endforelse
        </div>
    </div>
</section>