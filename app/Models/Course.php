<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title', 'description', 'category', 'instructor_name',
        'price', 'original_price', 'thumbnail', 'preview_video',
        'duration', 'level', 'badge', 'rating', 'students_count', 'is_published'
    ];

    protected $withCount = ['lessons'];

    protected $casts = ['is_published' => 'boolean'];

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function exam()
    {
        return $this->hasOne(Exam::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}