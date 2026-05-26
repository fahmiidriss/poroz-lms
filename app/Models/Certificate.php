<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'certificate_number',
        'user_id',
        'course_id',
        'exam_attempt_id',
        'score',
        'pdf_path',      // ✅ tambah ini
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function examAttempt()
    {
        return $this->belongsTo(ExamAttempt::class);
    }

    public static function generateNumber(): string
    {
        return 'EDUPRO-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }
}