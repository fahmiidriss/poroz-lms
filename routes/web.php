<?php
// ═══════════════════════════════════════════════════════
// routes/web.php — LENGKAP
// ═══════════════════════════════════════════════════════

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminExamController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminCertificateController;
use App\Http\Controllers\ContactController;

// ─── PUBLIC ───────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/tentang', function () {return view('about.index');})->name('about');

// Di luar grup auth (bisa diakses tanpa login)
Route::get('/kontak',  [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'send'])->name('contact.send');

// Route halaman offline
Route::get('/offline', function () {
    return view('offline');
})->name('offline');

// Verifikasi sertifikat publik
Route::get('/verify/{number}', [CertificateController::class, 'verify'])->name('certificate.verify');

// Auth (Breeze)
require __DIR__.'/auth.php';

// ─── USER (login required) ─────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard User
    Route::get('/dashboard', [CourseController::class, 'dashboard'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pembayaran
    Route::get('/payment/{course}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{course}', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/transactions', [PaymentController::class, 'history'])->name('payment.history');

    // Video Player
    Route::get('/learn/{course}', [VideoController::class, 'index'])
         ->middleware('course.access')->name('learn.index');
    Route::get('/learn/{course}/lesson/{lesson}', [VideoController::class, 'show'])
         ->middleware('course.access')->name('learn.lesson');


    // Stream video (proteksi)
    Route::get('/stream/{lesson}', [VideoController::class, 'stream'])
     ->name('video.stream');
     
     // Stream PDF (proteksi)
      Route::get('/lesson/{lesson}/pdf', [VideoController::class, 'streamPdf'])
         ->name('lesson.pdf');

    // Progress lesson
    Route::post('/progress/{lesson}', [VideoController::class, 'markComplete'])
         ->middleware('course.access')->name('lesson.complete');

    // Ujian
    Route::get('/exam/{course}', [ExamController::class, 'show'])
         ->middleware('course.access')->name('exam.show');
    Route::post('/exam/{course}', [ExamController::class, 'submit'])
         ->middleware('course.access')->name('exam.submit');
    Route::get('/exam/{course}/result/{attempt}', [ExamController::class, 'result'])
         ->name('exam.result');

    // Sertifikat User
     Route::get('/certificates', [CertificateController::class, 'index'])
          ->name('certificate.index');
     Route::get('/certificate/{certificate}', [CertificateController::class, 'show'])
          ->name('certificate.show');
     Route::get('/certificate/{certificate}/download', [CertificateController::class, 'download'])
          ->name('certificate.download');
     Route::get('/certificate/{certificate}/view', [CertificateController::class, 'view'])
          ->name('certificate.view');
     Route::get('/certificate/{certificate}/view', [CertificateController::class, 'view'])
          ->name('certificate.view');

// Tambah route admin kelola sertifikat
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function() {
    // ... route admin lainnya ...
    Route::get('certificates', [AdminCertificateController::class, 'index'])
         ->name('certificates.index');
    Route::get('certificates/create', [AdminCertificateController::class, 'create'])
         ->name('certificates.create');
    Route::post('certificates', [AdminCertificateController::class, 'store'])
         ->name('certificates.store');
    Route::post('certificates/{certificate}/upload', [AdminCertificateController::class, 'uploadPdf'])
         ->name('certificates.upload');
    Route::delete('certificates/{certificate}', [AdminCertificateController::class, 'destroy'])
         ->name('certificates.destroy');
});
});

// ─── ADMIN ────────────────────────────────────────────
Route::middleware(['auth', 'admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ── Kelola Kursus (CRUD) ──
    Route::get('courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::get('courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::get('courses/{course}', [AdminCourseController::class, 'show'])->name('courses.show');
    Route::get('courses/{course}/edit', [AdminCourseController::class, 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::delete('courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');
    Route::patch('courses/{course}/toggle', [AdminCourseController::class, 'toggle'])->name('courses.toggle');
    

    // Lesson dalam kursus
    Route::post('courses/{course}/lessons', [AdminCourseController::class, 'storeLesson'])
         ->name('courses.lessons.store');
    Route::delete('courses/{course}/lessons/{lesson}', [AdminCourseController::class, 'destroyLesson'])
         ->name('courses.lessons.destroy');
    Route::put('courses/{course}/lessons/{lesson}', [AdminCourseController::class, 'updateLesson'])
     ->name('courses.lessons.update');

    // ── Kelola Ujian (CRUD Soal) ──
    Route::get('exams', [AdminExamController::class, 'index'])->name('exams.index');
    Route::get('exams/{exam}', [AdminExamController::class, 'show'])->name('exams.show');
    Route::patch('exams/{exam}', [AdminExamController::class, 'update'])->name('exams.update');
    Route::patch('exams/{exam}/toggle', [AdminExamController::class, 'toggle'])->name('exams.toggle');

    // Soal ujian
    Route::post('exams/{exam}/questions', [AdminExamController::class, 'storeQuestion'])
         ->name('exams.questions.store');
    Route::put('questions/{question}', [AdminExamController::class, 'updateQuestion'])
         ->name('exams.questions.update');
    Route::delete('questions/{question}', [AdminExamController::class, 'destroyQuestion'])
         ->name('exams.questions.destroy');

    // ── Kelola Pengguna ──
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');

    // ── Kelola Pembayaran ──
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');
    Route::get('payments/{payment}/proof', [AdminPaymentController::class, 'proof'])->name('payments.proof');


    // ✅ Kelola Sertifikat
    Route::get('certificates', [AdminCertificateController::class, 'index'])
         ->name('certificates.index');
    Route::get('certificates/create', [AdminCertificateController::class, 'create'])
         ->name('certificates.create');
    Route::post('certificates', [AdminCertificateController::class, 'store'])
         ->name('certificates.store');
    Route::post('certificates/{certificate}/upload', [AdminCertificateController::class, 'uploadPdf'])
         ->name('certificates.upload');
    Route::delete('certificates/{certificate}', [AdminCertificateController::class, 'destroy'])
         ->name('certificates.destroy');
});