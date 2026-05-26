@extends('emails.layout')
@section('content')
<h1>🎉 Selamat Datang!</h1>
<p>Halo, <strong>{{ $user->name }}</strong>!</p>
<p>
    Terima kasih telah bergabung di <strong>Poroz Institut</strong>.
    Akun kamu sudah berhasil dibuat dan siap digunakan.
</p>

<div class="success-box">
    <p style="margin:0;color:#166534;font-weight:600">
        ✅ Akun berhasil dibuat dengan email: <strong>{{ $user->email }}</strong>
    </p>
</div>

<p>Dengan akun Poroz Institut, kamu bisa:</p>
<table style="width:100%;margin:16px 0">
    @foreach([
        ['🎓','Akses ratusan kursus berkualitas'],
        ['📹','Tonton video pembelajaran HD'],
        ['📋','Ikuti ujian online & dapatkan sertifikat'],
        ['🏆','Raih sertifikat resmi yang diakui industri'],
    ] as [$icon, $text])
    <tr>
        <td style="padding:6px 0;font-size:14px;color:#374151">
            {{ $icon }} {{ $text }}
        </td>
    </tr>
    @endforeach
</table>

<div class="divider"></div>

<div style="text-align:center;margin:28px 0">
    <a href="{{ url('/courses') }}" class="btn">
        🚀 Jelajahi Kursus Sekarang
    </a>
</div>

<p style="font-size:13px;color:#64748B;text-align:center">
    Semoga ilmu yang kamu pelajari menjadi berkah.<br>
    <em>"Menuntut ilmu adalah kewajiban setiap Muslim."</em>
</p>
@endsection