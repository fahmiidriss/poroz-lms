<?php
// ════════════════════════════════════════════════════════
// 1. app/Http/Controllers/ContactController.php
// ════════════════════════════════════════════════════════

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'topic'   => 'required|string',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:20',
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'topic.required'   => 'Pilih topik pesan.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 20 karakter.',
        ]);

        $topicLabels = [
            'info_kursus' => 'Informasi Kursus',
            'pembayaran'  => 'Masalah Pembayaran',
            'teknis'      => 'Masalah Teknis',
            'sertifikat'  => 'Sertifikat',
            'kerjasama'   => 'Kerjasama / Partnership',
            'lainnya'     => 'Lainnya',
        ];

        $data = [
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone ?? '-',
            'topic'       => $topicLabels[$request->topic] ?? $request->topic,
            'subject'     => $request->subject,
            'userMessage' => $request->message,
        ];

        // ✅ Kirim email ke admin
        try {
            Mail::send('emails.contact', $data, function ($mail) use ($data) {
                $mail->to(config('mail.from.address'))
                     ->replyTo($data['email'], $data['name'])
                     ->subject('📨 Pesan Kontak: ' . $data['subject']);
            });
        } catch (\Exception $e) {
            \Log::error('Contact email error: ' . $e->getMessage());
        }

        return redirect()->route('contact')
                         ->with('contact_success', true);
    }
}


// ════════════════════════════════════════════════════════
// 2. TAMBAHKAN di routes/web.php (di luar grup auth)
// ════════════════════════════════════════════════════════

/*
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'send'])->name('contact.send');
*/


// ════════════════════════════════════════════════════════
// 3. resources/views/emails/contact.blade.php
// Simpan file ini di folder emails
// ════════════════════════════════════════════════════════

/*
Isi file emails/contact.blade.php ada di bawah (terpisah)
*/