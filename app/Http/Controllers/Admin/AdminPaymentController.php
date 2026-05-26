<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Admin/AdminPaymentController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Mail\PaymentVerifiedMail;
use App\Mail\PaymentRejectedMail;
use Illuminate\Support\Facades\Mail;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');

        $payments = Payment::with(['user', 'course'])
                           ->when($status, fn($q) => $q->where('status', $status))
                           ->latest()
                           ->paginate(15);

        $stats = [
            'total'   => Payment::count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'success' => Payment::where('status', 'success')->count(),
            'failed'  => Payment::where('status', 'failed')->count(),
        ];

        $pendingCount = $stats['pending'];

        return view('admin.payments.index', compact('payments', 'stats', 'pendingCount'));
    }

    public function verify(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $payment->update([
            'status'      => 'success',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Berikan akses kursus ke user
        Enrollment::firstOrCreate(
            ['user_id' => $payment->user_id, 'course_id' => $payment->course_id],
            ['enrolled_at' => now(), 'progress_percent' => 0]
        );

        // Tambah jumlah peserta kursus
        $payment->course->increment('students_count');

        Mail::to($payment->user->email)->send(new PaymentVerifiedMail($payment));
        return back()->with('success', 'Pembayaran diverifikasi & email notifikasi terkirim!');
    }

    public function reject(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $payment->update([
            'status'      => 'failed',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        Mail::to($payment->user->email)->send(new PaymentRejectedMail($payment));
        return back()->with('success', 'Pembayaran ditolak & email notifikasi terkirim!');
    }

    public function proof(Payment $payment)
    {
        if (!$payment->proof_image) {
            abort(404, 'Bukti transfer tidak ditemukan.');
        }

        return Storage::disk('local')->response($payment->proof_image);
    }
}