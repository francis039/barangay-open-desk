<?php

namespace App\Models;

use Database\Factories\OfficialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Official extends Model
{
    /** @use HasFactory<OfficialFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'image',
    ];

    public function availability(): HasOne
    {
        return $this->hasOne(OfficialAvailability::class);
    }

    public function imageUrl(): ?string
    {
        if ($this->image === null) {
            return null;
        }

        if (str_starts_with($this->image, 'storage/officials/')) {
            return route('uploads.show', [
                'collection' => 'officials',
                'filename' => basename($this->image),
            ]);
        }

        return asset($this->image);
    }
}
