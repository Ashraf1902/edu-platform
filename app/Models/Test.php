<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Test extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'lesson_id', 'title', 'type', 'scheduled_at', 'duration_minutes', 'total_marks',
    ];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }

    public function resultFor(?User $user): ?TestResult
    {
        if (! $user) {
            return null;
        }

        return $this->results()->where('user_id', $user->id)->first();
    }

    public function isUpcoming(): bool
    {
        return $this->scheduled_at->isFuture();
    }

    public function isUrgent(): bool
    {
        return $this->isUpcoming() && now()->diffInHours($this->scheduled_at) <= 72;
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }

    public function isAvailable(): bool
    {
        return $this->scheduled_at->isPast();
    }
}
