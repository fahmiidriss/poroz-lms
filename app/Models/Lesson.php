<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'title', 'description', 'video_path',
        'pdf_path', 'duration_minutes', 'order', 'is_preview'
    ];

    protected $casts = ['is_preview' => 'boolean'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
}