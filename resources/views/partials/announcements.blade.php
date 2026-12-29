
<section class="py-5 bg-white" id="announcements">

    <div class="container">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">

            <div>

                <span class="text-primary fw-semibold text-uppercase small">
                    Stay Updated
                </span>

                <h2 class="display-5 fw-bold text-dark mt-2 mb-2">
                    Latest <span class="text-primary">Announcements</span>
                </h2>

                <p class="text-secondary lead mb-0">
                    Stay informed about the latest news, activities, and important updates
                    from Barangay Bagacay.
                </p>

            </div>

            @if ($announcements->count() > 3)
                <a href="{{ route('announcements.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    View All Announcements
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            @endif

        </div>

        <div class="row g-4">

            @forelse ($announcements->take(3) as $announcement)

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                        @if ($announcement->image)
                            <img
                                src="{{ route('uploads.show', ['collection' => 'announcements', 'filename' => basename($announcement->image)]) }}"
                                class="card-img-top object-fit-cover"
                                alt="{{ $announcement->title }}"
                                height="220">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center"
                                style="height: 220px;">
                                <i class="bi bi-megaphone text-primary display-3"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                    {{ $announcement->category }}
                                </span>

                                <small class="text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $announcement->created_at->format('F d, Y') }}
                                </small>

                            </div>

                            <h5 class="fw-bold text-dark mb-3">
                                {{ $announcement->title }}
                            </h5>

                            <p class="text-secondary mb-0">
                                {{ \Illuminate\Support\Str::limit($announcement->description, 150) }}
                            </p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-megaphone text-secondary display-3"></i>

                        <h5 class="fw-bold mt-3">
                            No Announcements Yet
                        </h5>

                        <p class="text-muted mb-0">
                            Please check back later for the latest barangay updates.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>
