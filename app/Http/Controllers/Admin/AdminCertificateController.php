<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\CertificateReadyMail;
use Illuminate\Support\Facades\Mail;

class AdminCertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificate::with(['user', 'course'])->latest();

        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) =>
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%')
            );
        }

        if ($request->filled('status')) {
            if ($request->status === 'uploaded') {
                $query->whereNotNull('pdf_path');
            } else {
                $query->whereNull('pdf_path');
            }
        }

        $certificates = $query->paginate(15);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $users   = User::where('role', 'user')->orderBy('name')->get();
        $courses = Course::where('is_published', true)->orderBy('title')->get();

        return view('admin.certificates.create', compact('users', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'score'     => 'required|integer|min:0|max:100',
            'pdf_file'  => 'required|file|mimes:pdf|max:10240',
            'issued_at' => 'nullable|date',
        ]);

        $exists = Certificate::where('user_id', $request->user_id)
                             ->where('course_id', $request->course_id)
                             ->exists();

        if ($exists) {
            return back()->with('error', 'User ini sudah memiliki sertifikat untuk kursus ini.')
                         ->withInput();
        }

        $pdfPath = $request->file('pdf_file')
                           ->store('certificates', 'local');

        Certificate::create([
            'certificate_number' => Certificate::generateNumber(),
            'user_id'            => $request->user_id,
            'course_id'          => $request->course_id,
            'score'              => $request->score,
            'pdf_path'           => $pdfPath,
            'issued_at'          => $request->issued_at ?? now(),
        ]);

        return redirect()->route('admin.certificates.index')
                         ->with('success', 'Sertifikat berhasil dibuat!');
    }

    public function uploadPdf(Request $request, Certificate $certificate)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        if ($certificate->pdf_path) {
            Storage::disk('local')->delete($certificate->pdf_path);
        }

        $pdfPath = $request->file('pdf_file')
                           ->store('certificates', 'local');

        $certificate->update(['pdf_path' => $pdfPath]);

        Mail::to($certificate->user->email)->send(new CertificateReadyMail($certificate));
       return back()->with('success', 'PDF diupload & email notifikasi terkirim ke peserta!');
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->pdf_path) {
            Storage::disk('local')->delete($certificate->pdf_path);
        }

        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus!');
    }
}