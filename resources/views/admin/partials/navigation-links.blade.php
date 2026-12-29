<nav aria-label="Admin menu">
    <p class="text-white-50 small fw-bold text-uppercase">Main Menu</p>

    <ul class="nav nav-pills flex-column gap-2">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('admin.dashboard'),
                ])
                @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <i class="bi bi-house-door me-2" aria-hidden="true"></i>
                Home
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.announcements.index') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('admin.announcements.*'),
                ])
                @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif>
                <i class="bi bi-megaphone me-2" aria-hidden="true"></i>
                Manage Announcements
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.officials.index') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('admin.officials.*'),
                ])
                @if (request()->routeIs('admin.officials.*')) aria-current="page" @endif>
                <i class="bi bi-people me-2" aria-hidden="true"></i>
                Manage Officials
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.residents.index') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('admin.residents.*'),
                ])
                @if (request()->routeIs('admin.residents.*')) aria-current="page" @endif>
                <i class="bi bi-person-vcard me-2" aria-hidden="true"></i>
                Registered Residents
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.document-requests.index') }}"
                @class([
                    'nav-link text-white',
                    'active' => request()->routeIs('admin.document-requests.*'),
                ])
                @if (request()->routeIs('admin.document-requests.*')) aria-current="page" @endif>
                <i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>
                Document Requests
            </a>
        </li>
    </ul>
</nav>
