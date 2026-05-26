<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function store(Request $request, Course $course)
    {
        // VALIDASI
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimes:mp4,mov',
            'pdf' => 'nullable|file|mimes:pdf',
            'duration_minutes' => 'nullable|integer',
        ]);

        // UPLOAD VIDEO
        $videoPath = $request->file('video')->store('videos', 'public');

        // UPLOAD PDF (opsional)
        $pdfPath = $request->file('pdf')
            ? $request->file('pdf')->store('pdfs', 'public')
            : null;

        // SIMPAN KE DATABASE
        Lesson::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'video_path' => $videoPath,
            'pdf_path' => $pdfPath,
            'duration_minutes' => $request->duration_minutes,
            'is_preview' => $request->has('is_preview'),
        ]);

        return back()->with('success', 'Lesson berhasil ditambahkan');
    }
}