<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CltLayer extends Model
{
    protected $guarded = ['id'];

    protected $appends = [
        'orientation_label',
        'grade_badge_classes',
    ];

    /**
     * Get the cltLayup that owns the CltLayer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cltLayup(): BelongsTo
    {
        return $this->belongsTo(CltLayup::class);
    }

    public function getOrientationLabelAttribute(): string
    {
        return ((int) $this->angle) === 90 ? '90°' : '0°';
    }

    public function getGradeBadgeClassesAttribute(): string
    {
        return match (strtoupper((string) $this->grade)) {
            'C24' => 'bg-emerald-50 text-emerald-700',
            'C16' => 'bg-amber-50 text-amber-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
