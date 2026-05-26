@extends('emails.layout')
@section('content')
<h1>🏆 Sertifikat Kamu Sudah Siap!</h1>
<p>Halo, <strong>{{ $certificate->user->name }}</strong>!</p>
<p>
    Selamat! Sertifikat kelulusan kamu untuk kursus
    <strong>{{ $certificate->course->title }}</strong>
    sudah siap diunduh!
</p>

<div class="success-box">
    <p style="margin:0;color:#166534;font-weight:700;font-size:15px">
        🎓 Selamat atas pencapaianmu!
    </p>
</div>

<div class="info-box">
    <div class="info-row">
        <span class="info-label">No. Sertifikat</span>
        <span class="info-value" style="font-family:monospace;font-size:12px">
            {{ $certificate->certificate_number }}
        </span>
    </div>
    <div class="info-row">
        <span class="info-label">Kursus</span>
        <span class="info-value">{{ $certificate->course->title }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Nilai Ujian</span>
        <span class="info-value" style="color:#166534">{{ $certificate->score }}%</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tanggal Terbit</span>
        <span class="info-value">{{ $certificate->issued_at->format('d F Y') }}</span>
    </div>
</div>

<p>
    Sertifikat ini memiliki nomor unik yang bisa diverifikasi keasliannya.
    Tambahkan ke LinkedIn atau portofolio kamu!
</p>

<div style="text-align:center;margin:28px 0">
    <a href="{{ url('/certificate/' . $certificate->id) }}" class="btn">
        📥 Lihat & Download Sertifikat
    </a>
</div>

<p style="font-size:13px;color:#64748B;text-align:center">
    Verifikasi sertifikat: <a href="{{ url('/verify/' . $certificate->certificate_number) }}"
    style="color:#166534">{{ url('/verify/' . $certificate->certificate_number) }}</a>
</p>

<div class="divider"></div>

<p style="font-size:13px;color:#64748B;text-align:center">
    <em>"Ilmu adalah warisan para Nabi, dan orang yang berilmu<br>
    adalah pewaris para Nabi."</em>
</p>
@endsection