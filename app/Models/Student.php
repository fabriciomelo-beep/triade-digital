<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'class_id',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'status',
        'user_id',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function chatConversations(): HasMany
    {
        return $this->hasMany(ChatConversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_guardians')
            ->withPivot(['relationship', 'can_view_records', 'can_receive_messages'])
            ->withTimestamps();
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function occurrences(): HasMany
    {
        return $this->hasMany(StudentOccurrence::class);
    }

    public function hasDeletionDependencies(): bool
    {
        return $this->attendances()->exists()
            || $this->alerts()->exists()
            || $this->grades()->exists()
            || $this->occurrences()->exists()
            || $this->chatConversations()->exists()
            || $this->guardians()->exists()
            || $this->user()->exists();
    }
}
