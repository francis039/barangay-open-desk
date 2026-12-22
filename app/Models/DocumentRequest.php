<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRequest extends Model
{
    public const STATUS_PENDING = 'Pending';

    public const STATUS_PROCESSING = 'Processing';

    public const STATUS_READY_FOR_PICKUP = 'Ready for Pickup';

    public const STATUS_RELEASED = 'Released';

    public const STATUS_REJECTED = 'Rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING,
        self::STATUS_READY_FOR_PICKUP,
        self::STATUS_RELEASED,
        self::STATUS_REJECTED,
    ];

    public const DOCUMENT_TYPES = [
        'Barangay Clearance',
        'Certificate of Indigency',
        'Certificate of Residency',
        'First-Time Job Seeker Certificate',
        'Business Clearance',
        'Other Barangay Certificate',
    ];

    protected $fillable = [
        'resident_id',
        'document_type',
        'purpose',
        'status',
        'admin_remarks',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}
