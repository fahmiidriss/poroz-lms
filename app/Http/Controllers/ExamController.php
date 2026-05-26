<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function show(Course $course)
    {
        $exam = $course->exam;
        if (!$exam || !$exam->is_active) {
            return back()->with('error', 'Ujian belum tersedia untuk kursus ini.');
        }
        $questions = $exam->questions()->get();
        return view('exam.show', compact('course', 'exam', 'questions'));
    }

    public function submit(Request $request, Course $course)
    {
        $exam = $course->exam;
        $questions = $exam->questions()->get();

        $answers = $request->input('answers', []);
        $correctCount = 0;

        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            if ((int)$userAnswer === $question->correct_option) {
                $correctCount++;
            }
        }

        $score = $questions->count() > 0
            ? round(($correctCount / $questions->count()) * 100)
            : 0;
        $isPassed = $score >= $exam->passing_score;

        $attempt = ExamAttempt::create([
            'user_id'         => Auth::id(),
            'exam_id'         => $exam->id,
            'score'           => $score,
            'correct_count'   => $correctCount,
            'total_questions' => $questions->count(),
            'is_passed'       => $isPassed,
            'answers'         => $answers,
            'started_at'      => now()->subMinutes(5),
            'finished_at'     => now(),
        ]);

        // Auto-generate sertifikat jika lulus
        if ($isPassed && !Certificate::where('user_id', Auth::id())
                                     ->where('course_id', $course->id)->exists()) {
            Certificate::create([
                'certificate_number' => Certificate::generateNumber(),
                'user_id'            => Auth::id(),
                'course_id'          => $course->id,
                'exam_attempt_id'    => $attempt->id,
                'score'              => $score,
                'issued_at'          => now(),
            ]);
        }

        return redirect()->route('exam.result', [$course, $attempt]);
    }

    public function result(Course $course, ExamAttempt $attempt)
    {
        $certificate = null;
        if ($attempt->is_passed) {
            $certificate = Certificate::where('user_id', Auth::id())
                                      ->where('course_id', $course->id)
                                      ->first();
        }
        return view('exam.result', compact('course', 'attempt', 'certificate'));
    }
}