<?php

namespace App\Models;

use App\Enums\LayerAngle;
use App\Enums\LayerGrade;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CltLayer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = [
        'orientation_label',
        'grade_badge_classes',
    ];

    protected function casts(): array
    {
        return [
            'angle' => LayerAngle::class,
            'grade' => LayerGrade::class,
        ];
    }

    /**
     * Get the cltLayup that owns the CltLayer
     */
    public function cltLayup(): BelongsTo
    {
        return $this->belongsTo(CltLayup::class);
    }

    public function getOrientationLabelAttribute(): string
    {
        return ($this->angle ?? LayerAngle::Longitudinal)->label();
    }

    public function getGradeBadgeClassesAttribute(): string
    {
        return ($this->grade ?? LayerGrade::C24)->badgeClasses();
    }
}
