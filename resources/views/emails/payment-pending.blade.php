@extends('emails.layout')
@section('content')
<h1>⏳ Pembayaran Menunggu Verifikasi</h1>
<p>Halo, <strong>{{ $payment->user->name }}</strong>!</p>
<p>
    Kami telah menerima bukti pembayaran kamu. Tim admin sedang
    memverifikasi pembayaran dalam <strong>1-3 jam kerja</strong>.
</p>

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
        <span class="info-label">Bank</span>
        <span class="info-value">{{ $payment->bank_name }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tanggal</span>
        <span class="info-value">{{ $payment->created_at->format('d M Y, H:i') }} WIB</span>
    </div>
    <div class="info-row">
        <span class="info-label">Status</span>
        <span style="color:#D97706;font-weight:700">⏳ Menunggu Verifikasi</span>
    </div>
</div>

<div class="warning-box">
    <p style="margin:0;color:#92400E;font-size:13px">
        ⚠️ Jika dalam 3 jam kerja pembayaran belum diverifikasi,
        silakan hubungi admin kami melalui WhatsApp.
    </p>
</div>

<div style="text-align:center;margin:24px 0">
    <a href="{{ url('/transactions') }}" class="btn">
        💳 Cek Status Pembayaran
    </a>
</div>
@endsection