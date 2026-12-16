<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alert extends Model
{
    protected $fillable = [
        'student_id',
        'type',
        'description',
        'is_resolved',
        'first_absence_on',
        'last_absence_on',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'first_absence_on' => 'date',
            'last_absence_on' => 'date',
            'resolved_at' => 'datetime',
        ];
    }

    protected function daysSinceFirstAbsence(): Attribute
    {
        return Attribute::get(function (): ?int {
            if (! $this->first_absence_on || $this->first_absence_on->isAfter(today())) {
                return null;
            }

            return (int) $this->first_absence_on->diffInDays(today());
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function followups(): HasMany
    {
        return $this->hasMany(AlertFollowup::class);
    }
}
