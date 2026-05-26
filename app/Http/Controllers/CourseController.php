<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Halaman daftar semua kursus
    public function index(Request $request)
    {
        $query = Course::where('is_published', true);

        // Filter by kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search by judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Sort
        match ($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating'     => $query->orderBy('rating', 'desc'),
            default      => $query->orderBy('students_count', 'desc'),
        };

        $courses    = $query->paginate(9);
        $categories = Course::where('is_published', true)
                             ->distinct()
                             ->pluck('category');

        return view('courses.index', compact('courses', 'categories'));
    }

    // Halaman detail kursus
   public function show(Course $course)
{
    if (!$course->is_published) {
        abort(404);
    }

    // Ambil semua lesson dengan urutan
    $lessons = $course->lessons()->orderBy('order')->get();

    // Cek apakah user sudah enroll
    $isEnrolled = Auth::check() && Auth::user()->isEnrolledIn($course);

    // Progress user
    $progress = 0;
    if ($isEnrolled) {
        $enrollment = \App\Models\Enrollment::where('user_id', Auth::id())
                        ->where('course_id', $course->id)
                        ->first();
        $progress = $enrollment?->progress_percent ?? 0;
    }

    return view('courses.show', compact('course', 'lessons', 'isEnrolled', 'progress'));
}

    // Dashboard user (kursus yang dimiliki)
    public function dashboard()
    {
        $user = Auth::user();

        // Kursus yang sudah dibeli & diverifikasi
        $enrollments = Enrollment::where('user_id', $user->id)
                                  ->with('course')
                                  ->latest()
                                  ->get();

        // Statistik
        $totalCourses     = $enrollments->count();
        $completedCourses = $enrollments->where('progress_percent', 100)->count();
        $certificates     = $user->certificates()->with('course')->latest()->get();
        $payments         = $user->payments()->with('course')->latest()->take(5)->get();

        return view('user.dashboard', compact(
            'enrollments',
            'totalCourses',
            'completedCourses',
            'certificates',
            'payments'
        ));
    }
}