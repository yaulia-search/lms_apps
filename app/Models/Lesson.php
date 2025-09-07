<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'content_type',
        'video_url',
        'file_path',
        'duration_minutes',
        'order',
        'is_free',
        'status',
        'course_id',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'order' => 'integer',
        'is_free' => 'boolean',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lesson) {
            if (empty($lesson->slug)) {
                $lesson->slug = Str::slug($lesson->title);
            }
        });

        static::updating(function ($lesson) {
            if ($lesson->isDirty('title') && empty($lesson->slug)) {
                $lesson->slug = Str::slug($lesson->title);
            }
        });
    }

    /**
     * Get the course that owns the lesson
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the progress records for this lesson
     */
    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Check if lesson is published
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if lesson is completed by a specific user
     */
    public function isCompletedBy(User $user): bool
    {
        return $this->progress()
                    ->where('user_id', $user->id)
                    ->where('is_completed', true)
                    ->exists();
    }

    /**
     * Get next lesson in the course
     */
    public function getNextLessonAttribute()
    {
        return $this->course->lessons()
                    ->where('order', '>', $this->order)
                    ->orderBy('order')
                    ->first();
    }

    /**
     * Get previous lesson in the course
     */
    public function getPreviousLessonAttribute()
    {
        return $this->course->lessons()
                    ->where('order', '<', $this->order)
                    ->orderByDesc('order')
                    ->first();
    }
}
