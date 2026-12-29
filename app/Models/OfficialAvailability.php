<?php

namespace App\Models;

use App\Enums\OfficialAvailabilityStatus;
use Database\Factories\OfficialAvailabilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficialAvailability extends Model
{
    /** @use HasFactory<OfficialAvailabilityFactory> */
    use HasFactory;

    protected $table = 'official_availability';

    protected $fillable = [
        'status',
        'remarks',
        'expected_return',
    ];

    protected function casts(): array
    {
        return [
            'status' => OfficialAvailabilityStatus::class,
            'expected_return' => 'datetime',
        ];
    }

    public function official(): BelongsTo
    {
        return $this->belongsTo(Official::class);
    }

    public function isConfirmed(): bool
    {
        $confirmationPeriodHours = (int) config('officials.availability_stale_after_hours', 24);

        return $this->updated_at?->greaterThanOrEqualTo(now()->subHours($confirmationPeriodHours)) ?? false;
    }
}
