<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $guarded = ['id'];

    protected $appends = [
        'initials',
        'supplier_code',
    ];

    /**
     * Get all of the cltLayoups for the Supplier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cltLayups(): HasMany
    {
        return $this->hasMany(CltLayup::class);
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = collect($words)
            ->filter()
            ->take(2)
            ->map(fn (string $word) => strtoupper(substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'SP';
    }

    public function getSupplierCodeAttribute(): string
    {
        $year = $this->created_at?->format('Y') ?? now()->format('Y');

        return 'SUP-' . $year . '-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function latestAuditDate(): ?string
    {
        $latestAudit = $this->cltLayups()
            ->whereNotNull('audit_date')
            ->latest('audit_date')
            ->value('audit_date');

        return $latestAudit ? \Illuminate\Support\Carbon::parse($latestAudit)->format('M d, Y') : null;
    }
}
