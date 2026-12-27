<?php

namespace App\Models;

use Database\Factories\AdmissionPathFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'description',
    'requirements',
    'quota',
    'fee',
    'opens_at',
    'closes_at',
    'is_published',
])]
class AdmissionPath extends Model
{
    /** @use HasFactory<AdmissionPathFactory> */
    use HasFactory;

    public const STATUS_UPCOMING = 'Akan dibuka';

    public const STATUS_OPEN = 'Dibuka';

    public const STATUS_CLOSED = 'Ditutup';

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'fee' => 'decimal:2',
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->is_published) {
                return self::STATUS_CLOSED;
            }

            if (now()->lt($this->opens_at)) {
                return self::STATUS_UPCOMING;
            }

            if (now()->gt($this->closes_at)) {
                return self::STATUS_CLOSED;
            }

            return self::STATUS_OPEN;
        });
    }
}
