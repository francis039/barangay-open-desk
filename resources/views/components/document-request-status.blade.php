<div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
</div>
@props(['status'])

@php
    $badgeClass = match ($status) {
        'Pending' => 'bg-warning text-dark',
        'Processing' => 'bg-info text-dark',
        'Ready for Pickup' => 'bg-success',
        'Released' => 'bg-primary',
        'Rejected' => 'bg-danger',
        default => 'bg-secondary',
    };
@endphp

<span {{ $attributes->class(['badge rounded-pill', $badgeClass]) }}>
    {{ $status }}
</span>
