<?php

namespace App\Models;

use App\Enums\LayupStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CltLayup extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = [
        'layup_code',
        'status_label',
        'status_badge_classes',
    ];

    protected function casts(): array
    {
        return [
            'status' => LayupStatus::class,
        ];
    }

    /**
     * Get the supplier that owns the CltLayup
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get all of the cltLayers for the CltLayup
     */
    public function cltLayers(): HasMany
    {
        return $this->hasMany(CltLayer::class);
    }

    public function getLayupCodeAttribute(): string
    {
        return 'L-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT).'-'.strtoupper(substr($this->revision ?? 'A', 0, 1));
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return ($this->status ?? LayupStatus::Draft)->badgeClasses();
    }

    public function getStatusLabelAttribute(): string
    {
        return ($this->status ?? LayupStatus::Draft)->label();
    }

    public function totalThickness(): float
    {
        return (float) $this->cltLayers->sum('thickness');
    }
}
