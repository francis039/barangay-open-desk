<nav aria-label="Resident menu">
    <p class="text-white-50 small fw-bold text-uppercase">Main Menu</p>

    <ul class="nav nav-pills flex-column gap-2">
        <li class="nav-item">
            <a href="{{ route('resident.dashboard') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('resident.dashboard'),
                ])
                @if (request()->routeIs('resident.dashboard')) aria-current="page" @endif>
                <i class="bi bi-house-door me-2" aria-hidden="true"></i>
                Home
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('resident.requests.create') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('resident.requests.create'),
                ])
                @if (request()->routeIs('resident.requests.create')) aria-current="page" @endif>
                <i class="bi bi-megaphone me-2" aria-hidden="true"></i>
                Request Documents
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('resident.requests.index') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('resident.requests.index'),
                ])
                @if (request()->routeIs('resident.requests.index')) aria-current="page" @endif>
                <i class="bi bi-people me-2" aria-hidden="true"></i>
                My Requests
            </a>
        </li>
    </ul>
</nav>
