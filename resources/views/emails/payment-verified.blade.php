@extends('emails.layout')
@section('content')
<h1>✅ Pembayaran Diverifikasi!</h1>
<p>Halo, <strong>{{ $payment->user->name }}</strong>!</p>
<p>
    Selamat! Pembayaran kamu telah <strong>berhasil diverifikasi</strong>.
    Akses kursus kamu sudah aktif dan bisa langsung digunakan!
</p>

<div class="success-box">
    <p style="margin:0;color:#166534;font-weight:700;font-size:15px">
        🎉 Akses kursus sudah aktif!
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
    <div class="info-row">
        <span class="info-label">Diverifikasi</span>
        <span class="info-value">{{ now()->format('d M Y, H:i') }} WIB</span>
    </div>
    <div class="info-row">
        <span class="info-label">Status</span>
        <span style="color:#166534;font-weight:700">✅ Berhasil</span>
    </div>
</div>

<p>Mulai belajar sekarang dan raih sertifikat resmi dari Poroz Institut!</p>

<div style="text-align:center;margin:28px 0">
    <a href="{{ url('/learn/' . $payment->course_id) }}" class="btn">
        ▶ Mulai Belajar Sekarang
    </a>
</div>

<p style="font-size:13px;color:#64748B;text-align:center">
    <em>"Barang siapa menempuh jalan untuk mencari ilmu,<br>
    maka Allah akan memudahkan baginya jalan menuju surga."</em><br>
    (HR. Muslim)
</p>
@endsection