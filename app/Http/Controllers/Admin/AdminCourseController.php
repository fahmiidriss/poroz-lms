<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Admin/AdminCourseController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCourseController extends Controller
{
    // ── INDEX: Daftar semua kursus ──────────────────────
    public function index(Request $request)
    {
        $query = Course::with('lessons');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('instructor_name', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $courses = $query->latest()->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    // ── CREATE: Form tambah kursus ──────────────────────
    public function create()
    {
        return view('admin.courses.form');
    }

    // ── STORE: Simpan kursus baru ───────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'category'        => 'required|string',
            'instructor_name' => 'required|string|max:255',
            'price'           => 'required|integer|min:0',
            'original_price'  => 'nullable|integer|min:0',
            'duration'        => 'nullable|string|max:50',
            'level'           => 'nullable|string',
            'badge'           => 'nullable|string|max:50',
            'rating'          => 'nullable|numeric|min:0|max:5',
            'thumbnail'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_published'    => 'nullable',
        ]);

        $data['is_published'] = $request->input('is_published', '0') === '1';

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);

        // Auto-buat exam untuk kursus baru
        Exam::create([
            'course_id'        => $course->id,
            'title'            => 'Ujian Akhir — ' . $course->title,
            'passing_score'    => 75,
            'duration_minutes' => 30,
            'is_active'        => true,
        ]);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Kursus "' . $course->title . '" berhasil ditambahkan!');
    }

    public function updateLesson(Request $request, Course $course, Lesson $lesson)
{
    $request->validate([
        'title'            => 'required|string|max:255',
        'description'      => 'nullable|string',
        'video'            => 'nullable|file|mimes:mp4,mov,avi|max:512000',
        'pdf'              => 'nullable|file|mimes:pdf|max:10240',
        'duration_minutes' => 'nullable|integer|min:1',
        'order'            => 'nullable|integer|min:1',
        'is_preview'       => 'nullable|boolean',
    ]);
 
    $data = [
        'title'            => $request->title,
        'description'      => $request->description,
        'duration_minutes' => $request->duration_minutes ?? $lesson->duration_minutes,
        'order'            => $request->order ?? $lesson->order,
        'is_preview'       => $request->boolean('is_preview'),
    ];
 
    // Ganti video jika ada upload baru
    if ($request->hasFile('video')) {
        // Hapus video lama
        if ($lesson->video_path) {
            Storage::disk('videos')->delete($lesson->video_path);
        }
        $data['video_path'] = $request->file('video')->store('lessons', 'videos');
    }
 
    // Ganti PDF jika ada upload baru
    if ($request->hasFile('pdf')) {
        // Hapus PDF lama
        if ($lesson->pdf_path) {
            Storage::disk('local')->delete($lesson->pdf_path);
        }
        $data['pdf_path'] = $request->file('pdf')->store('lesson-pdfs', 'local');
    }
 
    $lesson->update($data);
 
    return back()->with('success', 'Lesson "' . $lesson->title . '" berhasil diperbarui!');
}
 

    // ── SHOW: Detail kursus + kelola lesson ────────────
    public function show(Course $course)
    {
        $course->load('lessons');
        return view('admin.courses.show', compact('course'));
    }

    // ── EDIT: Form edit kursus ─────────────────────────
    public function edit(Course $course)
    {
        return view('admin.courses.form', compact('course'));
    }

    // ── UPDATE: Simpan perubahan kursus ────────────────
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'category'        => 'required|string',
            'instructor_name' => 'required|string|max:255',
            'price'           => 'required|integer|min:0',
            'original_price'  => 'nullable|integer|min:0',
            'duration'        => 'nullable|string|max:50',
            'level'           => 'nullable|string',
            'badge'           => 'nullable|string|max:50',
            'rating'          => 'nullable|numeric|min:0|max:5',
            'thumbnail'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_published'    => 'nullable',
        ]);

        $data['is_published'] = $request->input('is_published', '0') === '1';

        if ($request->hasFile('thumbnail')) {
            // Hapus thumbnail lama
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Kursus "' . $course->title . '" berhasil diperbarui!');
    }

    // ── DESTROY: Hapus kursus ──────────────────────────
    public function destroy(Course $course)
    {
        // Hapus semua video lesson
        foreach ($course->lessons as $lesson) {
            if ($lesson->video_path) {
                Storage::disk('videos')->delete($lesson->video_path);
            }
            if ($lesson->pdf_path) {
                Storage::disk('local')->delete($lesson->pdf_path);
            }
        }

        // Hapus thumbnail
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $title = $course->title;
        $course->delete(); // cascade delete lessons, exam, questions

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Kursus "' . $title . '" berhasil dihapus!');
    }

    // ── TOGGLE PUBLISH ─────────────────────────────────
    public function toggle(Course $course)
    {
        $course->update(['is_published' => !$course->is_published]);

        $status = $course->is_published ? 'dipublish' : 'dijadikan draft';

        return back()->with('success', 'Kursus "' . $course->title . '" berhasil ' . $status . '!');
    }

    // ── STORE LESSON ───────────────────────────────────
    public function storeLesson(Request $request, Course $course)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'video'            => 'required|file|mimes:mp4,mov,avi|max:512000',
            'pdf'              => 'nullable|file|mimes:pdf|max:10240',
            'duration_minutes' => 'nullable|integer|min:1',
            'order'            => 'nullable|integer|min:1',
            'is_preview'       => 'nullable|boolean',
        ]);

        $videoPath = $request->file('video')->store('lessons', 'videos');

        $pdfPath = null;
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('lesson-pdfs', 'local');
        }

        $order = $request->order ?? ($course->lessons()->max('order') + 1);

        Lesson::create([
            'course_id'        => $course->id,
            'title'            => $request->title,
            'description'      => $request->description,
            'video_path'       => $videoPath,
            'pdf_path'         => $pdfPath,
            'duration_minutes' => $request->duration_minutes ?? 0,
            'order'            => $order,
            'is_preview'       => $request->boolean('is_preview'),
        ]);

        return back()->with('success', 'Lesson "' . $request->title . '" berhasil ditambahkan!');
    }

    // ── DESTROY LESSON ─────────────────────────────────
    public function destroyLesson(Course $course, Lesson $lesson)
    {
        if ($lesson->video_path) {
            Storage::disk('videos')->delete($lesson->video_path);
        }
        if ($lesson->pdf_path) {
            Storage::disk('local')->delete($lesson->pdf_path);
        }

        $title = $lesson->title;
        $lesson->delete();

        return back()->with('success', 'Lesson "' . $title . '" berhasil dihapus!');
    }
}