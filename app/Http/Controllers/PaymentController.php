<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Mail\PaymentPendingMail;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function show(Course $course)
    {
        if (Auth::user()->isEnrolledIn($course)) {
            return redirect()->route('learn.index', $course)
                             ->with('info', 'Kamu sudah terdaftar di kursus ini.');
        }
        return view('payment.show', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'bank_name'   => 'required|string',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,pdf|max:5120',
            'notes'       => 'nullable|string|max:500',
        ]);

        $proofPath = $request->file('proof_image')
                             ->store('payment-proofs', 'local');

        Payment::create([
            'transaction_id' => Payment::generateTransactionId(),
            'user_id'        => Auth::id(),
            'course_id'      => $course->id,
            'amount'         => $course->price,
            'bank_name'      => $request->bank_name,
            'proof_image'    => $proofPath,
            'notes'          => $request->notes,
            'status'         => 'pending',
        ]);

        Mail::to($payment->user->email)->send(new PaymentPendingMail($payment));

        return redirect()->route('dashboard')
                     ->with('success', 'Bukti pembayaran dikirim! Cek email kamu.');
    }

    public function history()
    {
        $payments = Auth::user()->payments()
                        ->with('course')
                        ->latest()
                        ->paginate(10);
        return view('payment.history', compact('payments'));
    }
}