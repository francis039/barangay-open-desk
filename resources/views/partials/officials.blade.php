<section class="bg-light py-5" id="officials">
    <div class="container">

        {{-- Section Heading --}}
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

        {{-- Officials Cards --}}
        <div class="row g-4 justify-content-center">

            @php
                $officials = [
                    [
                        'name' => 'Official Name',
                        'position' => 'Punong Barangay',
                        'image' => 'images/officials/pro1.jpg',
                    ],
                    [
                        'name' => 'Official Name',
                        'position' => 'Barangay Kagawad',
                        'image' => 'images/officials/pro2.jpg',
                    ],
                    [
                        'name' => 'Official Name',
                        'position' => 'Barangay Kagawad',
                        'image' => 'images/officials/pro3.jpg',
                    ],
                    [
                        'name' => 'Official Name',
                        'position' => 'Barangay Kagawad',
                        'image' => 'images/officials/pro4.jpg',
                    ],
                ];
            @endphp

            @foreach ($officials as $official)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
                        <div class="card-body p-4">

                            <img
                                src="{{ asset($official['image']) }}"
                                alt="{{ $official['name'] }}"
                                class="rounded-circle img-thumbnail mb-3 object-fit-cover"
                                width="140"
                                height="140"
                            >

                            <h5 class="fw-bold text-dark mb-2">
                                {{ $official['name'] }}
                            </h5>

                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                {{ $official['position'] }}
                            </span>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>