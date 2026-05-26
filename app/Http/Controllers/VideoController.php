<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index(Course $course)
    {
        $lessons  = $course->lessons()->orderBy('order')->get();

        $progress = LessonProgress::where('user_id', Auth::id())
                        ->whereIn('lesson_id', $lessons->pluck('id'))
                        ->get()
                        ->keyBy('lesson_id');

        // ✅ Hitung progress
        $completedCount = $progress->where('is_completed', true)->count();
        $totalLessons   = $lessons->count();
        $pct            = $totalLessons > 0
                          ? round(($completedCount / $totalLessons) * 100)
                          : 0;

        $lesson = $lessons->first(); // lesson pertama sebagai default

        return view('learn.index', compact(
            'course',
            'lessons',
            'progress',
            'lesson',
            'completedCount',
            'totalLessons',
            'pct'
        ));
    }

    public function show(Course $course, Lesson $lesson)
    {
        $lessons  = $course->lessons()->orderBy('order')->get();

        $progress = LessonProgress::where('user_id', Auth::id())
                        ->whereIn('lesson_id', $lessons->pluck('id'))
                        ->get()
                        ->keyBy('lesson_id');

        // ✅ Hitung progress
        $completedCount = $progress->where('is_completed', true)->count();
        $totalLessons   = $lessons->count();
        $pct            = $totalLessons > 0
                          ? round(($completedCount / $totalLessons) * 100)
                          : 0;

        return view('learn.index', compact(
            'course',
            'lessons',
            'progress',
            'lesson',
            'completedCount',
            'totalLessons',
            'pct'
        ));
    }

    public function stream(Lesson $lesson): StreamedResponse
{
    if (!auth()->check()) abort(403);

    $user = auth()->user();
    if (!$lesson->is_preview && !$user->isEnrolledIn($lesson->course)) {
        abort(403);
    }

    if (!$lesson->video_path) abort(404, 'Video belum tersedia.');

    // ✅ Path yang BENAR berdasarkan hasil tinker
    $filePath = storage_path('app/videos/' . $lesson->video_path);

    if (!file_exists($filePath)) {
        abort(404, 'File tidak ada: ' . $filePath);
    }

    $fileSize = filesize($filePath);
    $start    = 0;
    $end      = $fileSize - 1;
    $status   = 200;

    $headers = [
        'Content-Type'        => 'video/mp4',
        'Accept-Ranges'       => 'bytes',
        'Content-Disposition' => 'inline',
        'Cache-Control'       => 'no-store',
    ];

    if (request()->hasHeader('Range')) {
        preg_match('/bytes=(\d+)-(\d*)/', request()->header('Range'), $matches);
        $start  = (int) $matches[1];
        $end    = isset($matches[2]) && $matches[2] !== '' ? (int)$matches[2] : $fileSize - 1;
        $end    = min($end, $fileSize - 1);
        $status = 206;
        $headers['Content-Range']  = "bytes {$start}-{$end}/{$fileSize}";
        $headers['Content-Length'] = $end - $start + 1;
    } else {
        $headers['Content-Length'] = $fileSize;
    }

    $s = $start; $e = $end; $p = $filePath;

    return response()->stream(function () use ($p, $s, $e) {
        $fp = fopen($p, 'rb');
        fseek($fp, $s);
        $remaining = $e - $s + 1;
        while (!feof($fp) && $remaining > 0) {
            $chunk = min(65536, $remaining);
            $data  = fread($fp, $chunk);
            $remaining -= strlen($data);
            echo $data;
            flush();
        }
        fclose($fp);
    }, $status, $headers);
}

    private function parseRange(string $range, int $fileSize): array
    {
        preg_match('/bytes=(\d+)-(\d*)/', $range, $matches);
        $start = (int) $matches[1];
        $end   = isset($matches[2]) && $matches[2] !== ''
                 ? (int) $matches[2]
                 : $fileSize - 1;
        return [$start, min($end, $fileSize - 1)];
    }

    public function markComplete(Request $request, Lesson $lesson)
    {
        LessonProgress::updateOrCreate(
            ['user_id'   => Auth::id(), 'lesson_id' => $lesson->id],
            ['is_completed' => true, 'watch_seconds' => $request->watch_seconds ?? 0]
        );

        $course       = $lesson->course;
        $totalLessons = $course->lessons()->count();
        $doneLessons  = LessonProgress::where('user_id', Auth::id())
                            ->whereIn('lesson_id', $course->lessons->pluck('id'))
                            ->where('is_completed', true)
                            ->count();

        $percent = $totalLessons > 0
                   ? round(($doneLessons / $totalLessons) * 100)
                   : 0;

        Enrollment::where('user_id', Auth::id())
                  ->where('course_id', $course->id)
                  ->update(['progress_percent' => $percent]);

        return response()->json(['progress' => $percent]);
    }

   public function streamPdf(Lesson $lesson)
{
    if (!auth()->check()) abort(403);

    if (!$lesson->is_preview && !auth()->user()->isEnrolledIn($lesson->course)) {
        abort(403);
    }

    if (!$lesson->pdf_path) abort(404, 'Tidak ada PDF.');

    // ✅ Path yang BENAR berdasarkan hasil tinker
    $filePath = storage_path('app/private/' . $lesson->pdf_path);

    if (!file_exists($filePath)) {
        abort(404, 'File PDF tidak ada: ' . $filePath);
    }

    $filename    = \Illuminate\Support\Str::slug($lesson->title) . '.pdf';
    $isDownload  = request()->has('download');
    $disposition = $isDownload ? 'attachment' : 'inline';

    return response()->file($filePath, [
        'Content-Type'        => 'application/pdf',
        'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
    ]);
}
}