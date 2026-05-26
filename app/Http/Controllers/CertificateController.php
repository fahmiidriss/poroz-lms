<?php
namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    // Daftar sertifikat milik user
    public function index()
    {
        $certificates = Auth::user()
                            ->certificates()
                            ->with('course')
                            ->latest()
                            ->get();

        return view('certificate.index', compact('certificates'));
    }

    // Tampilkan halaman sertifikat
    public function show(Certificate $certificate)
    {
        // Pastikan hanya pemilik yang bisa lihat
        if ($certificate->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('certificate.show', compact('certificate'));
    }

    // Download PDF sertifikat
    public function download(Certificate $certificate)
    {
        if ($certificate->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (!$certificate->pdf_path) {
            return back()->with('error', 'File PDF sertifikat belum tersedia. Silakan hubungi admin.');
        }

        // ✅ Cari file di storage/app/private/
        $filePath = storage_path('app/private/' . $certificate->pdf_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File PDF tidak ditemukan di server.');
        }

        $filename = 'Sertifikat-' . $certificate->certificate_number . '.pdf';

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // Buka PDF di browser (inline)
   public function view(Certificate $certificate)
{
    if ($certificate->user_id !== Auth::id()) {
        abort(403, 'Akses ditolak.');
    }

    if (!$certificate->pdf_path) {
        abort(404, 'PDF belum tersedia.');
    }

    // ✅ Cari file di storage/app/private/
    $filePath = storage_path('app/private/' . $certificate->pdf_path);

    if (!file_exists($filePath)) {
        abort(404, 'File PDF tidak ditemukan.');
    }

    $filename = 'Sertifikat-' . $certificate->certificate_number . '.pdf';

    return response()->file($filePath, [
        'Content-Type'        => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $filename . '"',
    ]);
}

    // Verifikasi sertifikat publik
    public function verify(string $number)
    {
        $certificate = Certificate::where('certificate_number', $number)
                                  ->with(['user', 'course'])
                                  ->firstOrFail();

        return view('certificate.verify', compact('certificate'));
    }
}