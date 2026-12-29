<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'course_id', 'certificate_number', 'issued_at', 'score'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function gradeLabel(): string
    {
        return match (true) {
            $this->score === null => '—',
            $this->score >= 90 => 'ممتاز',
            $this->score >= 80 => 'جيد جداً',
            $this->score >= 65 => 'جيد',
            $this->score >= 50 => 'مقبول',
            default => 'ضعيف',
        };
    }

    public function gradeColor(): string
    {
        return match (true) {
            $this->score === null => '#94a3b8',
            $this->score >= 90 => '#22c55e',
            $this->score >= 80 => '#22d3ee',
            $this->score >= 65 => '#6366f1',
            $this->score >= 50 => '#f59e0b',
            default => '#ef4444',
        };
    }
}
