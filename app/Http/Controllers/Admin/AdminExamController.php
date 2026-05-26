<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Admin/AdminExamController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminExamController extends Controller
{
    // ── INDEX: Daftar semua ujian ───────────────────────
    public function index()
    {
        $exams = Exam::with('course')
                     ->withCount('questions')
                     ->latest()
                     ->paginate(12);

        return view('admin.exams.index', compact('exams'));
    }

    // ── SHOW: Detail ujian + daftar soal ───────────────
    public function show(Exam $exam)
    {
        $exam->load('course');
        $questions = $exam->questions()->orderBy('order')->get();

        return view('admin.exams.show', compact('exam', 'questions'));
    }

    // ── UPDATE: Update setting ujian ───────────────────
    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'passing_score'    => 'required|integer|min:1|max:100',
            'duration_minutes' => 'required|integer|min:5',
        ]);

        $exam->update([
            'passing_score'    => $request->passing_score,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return back()->with('success', 'Pengaturan ujian berhasil diperbarui!');
    }

    // ── TOGGLE AKTIF/NONAKTIF ──────────────────────────
    public function toggle(Exam $exam)
    {
        $exam->update(['is_active' => !$exam->is_active]);

        $status = $exam->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', 'Ujian berhasil ' . $status . '!');
    }

    // ── STORE QUESTION: Tambah soal baru ───────────────
    public function storeQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'question_text'  => 'required|string',
            'options'        => 'required|array|min:2',
            'options.0'      => 'required|string',
            'options.1'      => 'required|string',
            'correct_option' => 'required|integer|min:0',
        ]);

        // Filter opsi yang tidak kosong
        $options = array_values(array_filter(
            $request->options,
            fn($o) => !empty(trim($o))
        ));

        if ($request->correct_option >= count($options)) {
            return back()
                ->withErrors(['correct_option' => 'Jawaban benar tidak valid.'])
                ->withInput();
        }

        $order = $exam->questions()->max('order') + 1;

        Question::create([
            'exam_id'        => $exam->id,
            'question_text'  => $request->question_text,
            'options'        => $options,
            'correct_option' => (int) $request->correct_option,
            'order'          => $order,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan!');
    }

    // ── UPDATE QUESTION: Edit soal ─────────────────────
    public function updateQuestion(Request $request, Question $question)
    {
        $request->validate([
            'question_text'  => 'required|string',
            'options'        => 'required|array|min:2',
            'options.0'      => 'required|string',
            'options.1'      => 'required|string',
            'correct_option' => 'required|integer|min:0',
        ]);

        // Filter opsi kosong
        $options = array_values(array_filter(
            $request->options,
            fn($o) => !empty(trim($o))
        ));

        $question->update([
            'question_text'  => $request->question_text,
            'options'        => $options,
            'correct_option' => (int) $request->correct_option,
        ]);

        return back()->with('success', 'Soal berhasil diperbarui!');
    }

    // ── DESTROY QUESTION: Hapus soal ───────────────────
    public function destroyQuestion(Question $question)
    {
        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus!');
    }
}