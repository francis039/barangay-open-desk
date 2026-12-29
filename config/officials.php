<?php

return [
    'availability_stale_after_hours' => max(
        1,
        (int) env('OFFICIAL_AVAILABILITY_STALE_AFTER_HOURS', 24),
    ),
];
