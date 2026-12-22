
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

            <a href="#" class="btn btn-outline-primary rounded-pill px-4">
                View All Announcements
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

        {{-- Announcement Cards --}}

        <div class="row g-4">

            @forelse ($announcements as $announcement)

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                        {{-- Announcement Image --}}

                        @if ($announcement->image)
                            <img
                                src="{{ asset('storage/' . $announcement->image) }}"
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

                            {{-- Category and Date --}}

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                    {{ $announcement->category }}
                                </span>

                                <small class="text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $announcement->created_at->format('F d, Y') }}
                                </small>

                            </div>

                            {{-- Title --}}

                            <h5 class="fw-bold text-dark mb-3">
                                {{ $announcement->title }}
                            </h5>

                            {{-- Description --}}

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

<!-- [
                    'title' => 'Community Clean-Up Drive',
                    'category' => 'Community Activity',
                    'date' => 'December 15, 2026',
                    'description' => 'All residents are encouraged to participate in our community clean-up drive to help maintain a clean and healthy environment.',
                    'image' => 'images/announcements/clenUp.jpg',
                ],
                [
                    'title' => 'Barangay Assembly Meeting',
                    'category' => 'Public Notice',
                    'date' => 'December 18, 2026',
                    'description' => 'Residents are invited to attend the upcoming barangay assembly to discuss community programs and important concerns.',
                    'image' => 'images/announcements/Assem.jpg',
                ],
                [
                    'title' => 'Community Health Program',
                    'category' => 'Health Program',
                    'date' => 'December 20, 2026',
                    'description' => 'Our barangay invites residents to participate in the scheduled community health program.',
                    'image' => 'images/announcements/health.jpg',
                ], -->