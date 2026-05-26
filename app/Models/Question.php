<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'exam_id',
        'question_text',
        'options',
        'correct_option',
        'order',
    ];

    protected $casts = [
        'options'        => 'array',  // ✅ wajib — agar JSON otomatis jadi array
        'correct_option' => 'integer',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}