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

                            @if ($official->availability?->isConfirmed())
                                @php($availability = $official->availability)
                                <div class="mt-3">
                                    <span class="badge rounded-pill {{ $availability->status->badgeClass() }} px-3 py-2">
                                        <i class="bi bi-circle-fill me-1" aria-hidden="true"></i>
                                        {{ $availability->status->label() }}
                                    </span>

                                    @if ($availability->status !== \App\Enums\OfficialAvailabilityStatus::Available && $availability->remarks)
                                        <p class="small text-secondary mt-2 mb-1">{{ $availability->remarks }}</p>
                                    @endif

                                    @if ($availability->status === \App\Enums\OfficialAvailabilityStatus::CurrentlyOut && $availability->expected_return)
                                        <p class="small text-secondary mt-1 mb-0">
                                            Expected back {{ $availability->expected_return->format('M j, Y g:i A') }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <div class="mt-3">
                                    <span class="badge rounded-pill text-bg-secondary px-3 py-2">
                                        Status Unconfirmed
                                    </span>
                                </div>
                            @endif

                            @if ($official->availability?->updated_at)
                                @php($availabilityUpdatedAt = $official->availability->updated_at->copy()->setTimezone('Asia/Manila'))
                                <p class="small text-secondary mt-2 mb-0">
                                    Last updated
                                    <time datetime="{{ $availabilityUpdatedAt->toIso8601String() }}">
                                        {{ $availabilityUpdatedAt->format('M j, Y g:i A') }}
                                    </time>
                                </p>
                            @else
                                <p class="small text-secondary mt-2 mb-0">No availability update yet</p>
                            @endif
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