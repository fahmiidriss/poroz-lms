@extends('emails.layout')
@section('content')
<h1>❌ Pembayaran Ditolak</h1>
<p>Halo, <strong>{{ $payment->user->name }}</strong>!</p>
<p>
    Maaf, pembayaran kamu untuk kursus
    <strong>{{ $payment->course->title }}</strong>
    tidak dapat diverifikasi.
</p>

<div class="danger-box">
    <p style="margin:0;color:#DC2626;font-weight:600">
        ❌ Pembayaran ditolak oleh admin
    </p>
</div>

<div class="info-box">
    <div class="info-row">
        <span class="info-label">ID Transaksi</span>
        <span class="info-value" style="font-family:monospace">{{ $payment->transaction_id }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Kursus</span>
        <span class="info-value">{{ $payment->course->title }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Jumlah</span>
        <span class="info-value">Rp {{ number_format($payment->amount,0,',','.') }}</span>
    </div>
</div>

<div class="warning-box">
    <p style="color:#92400E;font-size:13px;margin:0">
        <strong>Kemungkinan penyebab:</strong><br>
        • Bukti transfer tidak jelas / blur<br>
        • Nominal transfer tidak sesuai<br>
        • Rekening tujuan tidak sesuai<br>
        • Nama pengirim tidak terbaca
    </p>
</div>

<p>Silakan lakukan pembayaran ulang dengan memastikan:</p>
<p style="font-size:13px;color:#374151">
    ✅ Transfer tepat sejumlah <strong>Rp {{ number_format($payment->amount,0,',','.') }}</strong><br>
    ✅ Upload foto bukti transfer yang <strong>jelas dan tidak blur</strong><br>
    ✅ Pastikan nama dan nomor rekening <strong>sesuai</strong>
</p>

<div style="text-align:center;margin:24px 0">
    <a href="{{ url('/payment/' . $payment->course_id) }}" class="btn">
        🔄 Ulangi Pembayaran
    </a>
</div>

<p style="font-size:13px;color:#64748B;text-align:center">
    Butuh bantuan? Hubungi kami di
    <a href="https://wa.me/6281288334547" style="color:#166534;font-weight:600">WhatsApp</a>
</p>
@endsection