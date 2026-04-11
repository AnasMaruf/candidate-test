<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CltLayup extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'audit_date' => 'date',
    ];

    protected $appends = [
        'layup_code',
        'status_badge_classes',
    ];


    /**
     * Get the supplier that owns the CltLayup
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get all of the cltLayers for the CltLayup
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cltLayers(): HasMany
    {
        return $this->hasMany(CltLayer::class);
    }

    public function getLayupCodeAttribute(): string
    {
        return 'L-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT) . '-' . strtoupper(substr($this->revision ?? 'A', 0, 1));
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'draft' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'archived' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
            default => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
        };
    }

    public function totalThickness(): float
    {
        return (float) $this->cltLayers->sum('thickness');
    }
}
