<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id', 'title', 'subject', 'grade', 'description',
        'price', 'rating', 'students_count', 'lessons_count', 'hours_count',
    ];

    protected static array $gradeLabels = [
        'first' => 'الصف الأول الثانوي',
        'second' => 'الصف الثاني الثانوي',
        'third' => 'الصف الثالث الثانوي',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order_index');
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function getGradeLabelAttribute(): string
    {
        return self::$gradeLabels[$this->grade] ?? $this->grade;
    }

    public function isEnrolledBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->enrollments()->where('user_id', $user->id)->exists();
    }
}
