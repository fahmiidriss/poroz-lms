{{-- resources/views/home/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- ═══════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════ --}}
<section style="
    background: linear-gradient(135deg, #052E16 0%, #166534 40%, #15803D 70%, #16A34A 100%);
    padding: 90px 24px 80px;
    position: relative;
    overflow: hidden;
">
    {{-- Background Pattern --}}
    <div style="
        position: absolute; inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 40px 40px;
        pointer-events: none;
    "></div>

    {{-- Ornamen Islami --}}
    <div style="
        position:absolute;top:20px;right:40px;
        font-size:120px;color:rgba(255,255,255,.04);
        pointer-events:none;line-height:1;
    ">☪</div>
    <div style="
        position:absolute;bottom:-30px;left:-30px;
        width:250px;height:250px;border-radius:50%;
        background:rgba(255,255,255,.03);pointer-events:none;
    "></div>

    <div style="max-width:1280px;margin:0 auto;position:relative;z-index:1">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">

            {{-- Kiri --}}
            <div>
                <div style="
                    display:inline-flex;align-items:center;gap:8px;
                    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
                    color:white;padding:7px 16px;border-radius:50px;
                    font-size:13px;font-weight:500;margin-bottom:24px;
                    backdrop-filter:blur(8px);
                ">
                    <span style="color:#FCD34D">✦</span>
                    Platform Pelatihan Online Islami #1 Indonesia
                </div>

                <h1 style="
                    font-family:'Syne',sans-serif;
                    font-size:clamp(36px,5vw,58px);
                    font-weight:800;color:white;
                    line-height:1.1;margin-bottom:20px;
                ">
                    Tingkatkan Skill,<br>
                    <span style="color:#86EFAC">Raih Karir</span><br>
                    Impianmu
                </h1>

                <p style="
                    color:rgba(255,255,255,.8);font-size:17px;
                    line-height:1.75;margin-bottom:36px;max-width:480px;
                ">
                    Pelajari skill terkini dari instruktur terbaik. Dapatkan sertifikat resmi
                    yang diakui industri dengan nilai-nilai Islami yang menginspirasi.
                </p>

                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:40px">
                    <a href="{{ route('courses.index') }}" style="
                        background:white;color:#166534;
                        padding:14px 28px;border-radius:12px;
                        font-size:15px;font-weight:700;
                        text-decoration:none;transition:all .2s;
                        box-shadow:0 4px 24px rgba(0,0,0,.2);
                        display:inline-block;
                    "
                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 32px rgba(0,0,0,.25)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 24px rgba(0,0,0,.2)'">
                        Jelajahi Pelatihan →
                    </a>
                    <a href="{{ route('register') }}" style="
                        background:rgba(255,255,255,.1);
                        border:1.5px solid rgba(255,255,255,.3);
                        color:white;padding:13px 28px;border-radius:12px;
                        font-size:15px;font-weight:600;text-decoration:none;
                        transition:all .2s;display:inline-block;
                    "
                    onmouseover="this.style.background='rgba(255,255,255,.2)'"
                    onmouseout="this.style.background='rgba(255,255,255,.1)'">
                        Mulai Gratis
                    </a>
                </div>

                {{-- Stats --}}
                <div style="display:flex;gap:32px;flex-wrap:wrap">
                    @foreach([
                        ['50K+','Peserta Aktif'],
                        ['200+','Kursus Tersedia'],
                        ['98%','Kepuasan'],
                        ['5K+','Sertifikat'],
                    ] as [$num, $lbl])
                    <div style="text-align:center">
                        <span style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:white;display:block">
                            {{ $num }}
                        </span>
                        <span style="font-size:12px;color:rgba(255,255,255,.65);font-weight:500">
                            {{ $lbl }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Kanan — Preview Card --}}
            <div style="display:flex;justify-content:center">
                <div style="
                    background:white;border-radius:20px;
                    padding:28px;max-width:360px;width:100%;
                    box-shadow:0 20px 60px rgba(5,46,22,.3);
                ">
                    {{-- Header Card --}}
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
                        <div style="
                            width:48px;height:48px;background:linear-gradient(135deg,#166534,#16A34A);
                            border-radius:12px;display:flex;align-items:center;
                            justify-content:center;font-size:22px;
                        ">📈</div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:#166534">
                                Progress Belajar
                            </div>
                            <div style="font-size:12px;color:#64748B">3 kursus aktif</div>
                        </div>
                    </div>

                    {{-- Progress Items --}}
                    @foreach([
                        ['Python Data Science', 75],
                        ['UI/UX Design Figma', 45],
                        ['Digital Marketing', 90],
                    ] as [$name, $pct])
                    <div style="margin-bottom:14px">
                        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px">
                            <span style="color:#374151;font-weight:500">{{ $name }}</span>
                            <span style="color:#166534;font-weight:700">{{ $pct }}%</span>
                        </div>
                        <div style="height:8px;background:#F0FDF4;border-radius:50px;overflow:hidden">
                            <div style="
                                height:100%;width:{{ $pct }}%;
                                background:linear-gradient(90deg,#166534,#16A34A);
                                border-radius:50px;transition:width .8s ease;
                            "></div>
                        </div>
                    </div>
                    @endforeach

                    {{-- Footer Card --}}
                    <div style="
                        display:flex;align-items:center;gap:8px;
                        padding-top:16px;border-top:1px solid #F0FDF4;margin-top:4px;
                    ">
                        <div style="display:flex">
                            @foreach(['AR','BS','CD'] as $av)
                            <div style="
                                width:30px;height:30px;border-radius:50%;
                                border:2px solid white;margin-left:-8px;
                                background:linear-gradient(135deg,#166534,#16A34A);
                                display:flex;align-items:center;justify-content:center;
                                font-size:10px;font-weight:700;color:white;
                                {{ $loop->first ? 'margin-left:0' : '' }}
                            ">{{ $av }}</div>
                            @endforeach
                        </div>
                        <span style="font-size:12px;color:#64748B">+2.847 bergabung minggu ini</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     KURSUS POPULER
═══════════════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:#F8FFFE">
    <div style="max-width:1280px;margin:0 auto">

        {{-- Header --}}
        <div style="text-align:center;margin-bottom:52px">
            <div style="
                display:inline-flex;align-items:center;gap:8px;
                background:#F0FDF4;color:#166534;
                padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;
                border:1px solid #DCFCE7;margin-bottom:14px;
            ">🎓 Pelatihan Populer</div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,42px);font-weight:800;color:#052E16;margin-bottom:12px">
                Kursus Pilihan Terbaik
            </h2>
            <p style="font-size:16px;color:#64748B;max-width:520px;margin:0 auto;line-height:1.7">
                Dipilih berdasarkan rating tertinggi dan permintaan industri terkini
            </p>
        </div>

        {{-- Grid --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px">
            @forelse($courses as $course)
            @php
                $gradients = [
                    'Data Science' => 'linear-gradient(135deg,#166534,#052E16)',
                    'Desain'       => 'linear-gradient(135deg,#0D9488,#0F766E)',
                    'Marketing'    => 'linear-gradient(135deg,#7C3AED,#4C1D95)',
                    'Pemrograman'  => 'linear-gradient(135deg,#D97706,#B45309)',
                    'Bisnis'       => 'linear-gradient(135deg,#BE185D,#831843)',
                ];
                $icons = [
                    'Data Science' => '',
                    'Desain'       => '',
                    'Marketing'    => '',
                    'Pemrograman'  => '',
                    'Bisnis'       => '',
                ];
                $bg   = $gradients[$course->category] ?? 'linear-gradient(135deg,#166534,#052E16)';
                $icon = $icons[$course->category] ?? '';
            @endphp
            <a href="{{ route('courses.show', $course) }}"
               style="
                   background:white;border-radius:16px;
                   border:1.5px solid #E8F5E9;overflow:hidden;
                   text-decoration:none;display:block;
                   transition:all .25s;
               "
               onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(22,101,52,.1)';this.style.borderColor='#BBF7D0'"
               onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#E8F5E9'">

                {{-- Thumbnail --}}
                <div style="height:180px;{{ $bg }};display:flex;align-items:center;justify-content:center;position:relative">
                    <span style="font-size:60px;position:relative;z-index:1">{{ $icon }}</span>
                   @if($course->thumbnail)
    <img src="{{ Storage::url($course->thumbnail) }}"
         alt="{{ $course->title }}"
         style="width:100%;height:100%;object-fit:cover">
@else
    {{-- Fallback jika tidak ada thumbnail --}}
    <span style="font-size:60px">{{ $icon }}</span>
@endif
                </div>

                {{-- Body --}}
                <div style="padding:20px">
                    <div style="font-size:12px;color:#166534;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px">
                        {{ $course->category }}
                    </div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;color:#052E16;margin-bottom:10px;line-height:1.35">
                        {{ $course->title }}
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:14px">
                        <span style="font-size:13px;color:#64748B">👨‍🏫 {{ $course->instructor_name }}</span>
                        <span style="font-size:13px;color:#64748B">⏱ {{ $course->duration }}</span>
                        <span style="font-size:13px;color:#64748B">📹 {{ $course->lessons->count() }} video</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid #F0FDF4">
                        <div>
                            <span style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:#166534">
                                Rp {{ number_format($course->price,0,',','.') }}
                            </span>
                            @if($course->original_price)
                            <span style="font-size:12px;color:#9CA3AF;text-decoration:line-through;margin-left:6px">
                                Rp {{ number_format($course->original_price,0,',','.') }}
                            </span>
                            @endif
                        </div>
                        <div style="display:flex;align-items:center;gap:4px;font-size:13px;font-weight:600;color:#374151">
                            <span style="color:#F59E0B">★</span>
                            {{ $course->rating }}
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:#64748B">
                <div style="font-size:48px;margin-bottom:12px">📚</div>
                <p>Belum ada kursus tersedia</p>
            </div>
            @endforelse
        </div>

        {{-- CTA --}}
        <div style="text-align:center;margin-top:40px">
            <a href="{{ route('courses.index') }}" style="
                display:inline-block;
                background:linear-gradient(135deg,#166534,#16A34A);
                color:white;padding:14px 36px;border-radius:12px;
                font-size:15px;font-weight:700;text-decoration:none;
                box-shadow:0 4px 20px rgba(22,163,74,.3);transition:all .2s;
            "
            onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 28px rgba(22,163,74,.4)'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 20px rgba(22,163,74,.3)'">
                Lihat Semua Pelatihan →
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     KEUNGGULAN PLATFORM
═══════════════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:white;border-top:1px solid #F0FDF4;border-bottom:1px solid #F0FDF4">
    <div style="max-width:1280px;margin:0 auto">

        <div style="text-align:center;margin-bottom:52px">
            <div style="
                display:inline-flex;align-items:center;gap:8px;
                background:#F0FDF4;color:#166534;
                padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;
                border:1px solid #DCFCE7;margin-bottom:14px;
            ">⚡ Keunggulan Kami</div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,42px);font-weight:800;color:#052E16;margin-bottom:12px">
                Kenapa Pilih Poroz Institut?
            </h2>
            <p style="font-size:16px;color:#64748B;max-width:520px;margin:0 auto;line-height:1.7">
                Platform belajar Islami yang dirancang untuk kesuksesan karir dan kehidupan
            </p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px">
            @foreach([
                ['🎬','Video HD Berkualitas','Materi video streaming HD yang tidak bisa diunduh, memastikan konten eksklusif dan keamanan.'],
                ['📋','Ujian Online Otomatis','Sistem ujian pilihan ganda dengan penilaian instan. Lulus ujian dan dapatkan sertifikat digitalmu.'],
                ['🏆','Sertifikat Resmi','Sertifikat PDF dengan nomor unik terverifikasi yang diakui industri dan bisa ditambah ke LinkedIn.'],
                ['📱','Mobile Friendly','Belajar kapan saja dan di mana saja. Platform responsif dan optimal di semua perangkat.'],
                ['💳','Pembayaran Mudah','Transfer bank, upload bukti, dan akses kursus aktif dalam 1-3 jam setelah verifikasi admin.'],
                ['👨‍🏫','Instruktur Berpengalaman','Semua instruktur adalah praktisi industri aktif dengan pengalaman minimal 5 tahun.'],
            ] as [$icon, $title, $desc])
            <div style="
                background:#F0FDF4;border-radius:16px;padding:28px;
                border:1.5px solid #DCFCE7;transition:all .25s;cursor:default;
            "
            onmouseover="this.style.background='#DCFCE7';this.style.borderColor='#86EFAC';this.style.transform='translateY(-2px)'"
            onmouseout="this.style.background='#F0FDF4';this.style.borderColor='#DCFCE7';this.style.transform='none'">
                <div style="
                    width:52px;height:52px;
                    background:linear-gradient(135deg,#166534,#16A34A);
                    border-radius:14px;display:flex;
                    align-items:center;justify-content:center;
                    font-size:24px;margin-bottom:18px;
                    box-shadow:0 4px 12px rgba(22,163,74,.25);
                ">{{ $icon }}</div>
                <div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;color:#052E16;margin-bottom:10px">
                    {{ $title }}
                </div>
                <p style="font-size:14px;color:#475569;line-height:1.75;margin:0">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     TESTIMONI
═══════════════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:#F0FDF4">
    <div style="max-width:1280px;margin:0 auto">

        <div style="text-align:center;margin-bottom:52px">
            <div style="
                display:inline-flex;align-items:center;gap:8px;
                background:white;color:#166534;
                padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;
                border:1px solid #DCFCE7;margin-bottom:14px;
            ">💬 Testimoni</div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,42px);font-weight:800;color:#052E16">
                Kata Mereka yang Telah Lulus
            </h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px">
            @foreach([
                ['AR','Andi Rahmat','Data Analyst · PT Tokopedia','linear-gradient(135deg,#166534,#16A34A)',
                 '"Setelah menyelesaikan kursus Python Data Science di Poroz Institut, saya berhasil diterima sebagai Data Analyst. Materinya sangat komprehensif dan mudah dipahami!"'],
                ['DS','Dewi Saraswati','UI/UX Designer · Startup Fintech','linear-gradient(135deg,#D97706,#B45309)',
                 '"Platform paling lengkap yang pernah saya gunakan. Sertifikatnya benar-benar diakui HRD perusahaan tempat saya melamar. Sangat direkomendasikan!"'],
                ['BP','Budi Prasetyo','Digital Entrepreneur','linear-gradient(135deg,#0D9488,#0F766E)',
                 '"Kursus Digital Marketing-nya luar biasa! Dalam 3 bulan omzet bisnis online saya naik 300%. Video materinya jelas dan langsung praktikal."'],
            ] as [$av, $name, $role, $grad, $text])
            <div style="
                background:white;border-radius:16px;padding:28px;
                border:1.5px solid #DCFCE7;transition:all .25s;
            "
            onmouseover="this.style.boxShadow='0 8px 32px rgba(22,101,52,.1)';this.style.transform='translateY(-2px)'"
            onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                <div style="color:#F59E0B;font-size:18px;margin-bottom:16px">★★★★★</div>
                <p style="font-size:15px;color:#475569;line-height:1.75;margin-bottom:20px;font-style:italic">
                    {{ $text }}
                </p>
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="
                        width:44px;height:44px;border-radius:50%;{{ $grad }};
                        color:white;font-weight:700;font-size:15px;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;
                    ">{{ $av }}</div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#052E16">{{ $name }}</div>
                        <div style="font-size:13px;color:#64748B">{{ $role }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     QUOTE ISLAMI
═══════════════════════════════════════════════════ --}}
<section style="
    padding:60px 24px;
    background:linear-gradient(135deg,#166534,#15803D);
    text-align:center;
">
    <div style="max-width:700px;margin:0 auto">
        <div style="font-size:48px;margin-bottom:16px;opacity:.6">☪</div>
        <p style="
            font-family:'Syne',sans-serif;
            font-size:clamp(18px,3vw,26px);
            font-weight:700;color:white;
            line-height:1.6;margin-bottom:14px;
            font-style:italic;
        ">
            "Menuntut ilmu adalah kewajiban setiap Muslim"
        </p>
        <p style="font-size:14px;color:rgba(255,255,255,.7);font-weight:500">
            — HR. Ibn Majah
        </p>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════════════════ --}}
<section style="
    padding:80px 24px;text-align:center;
    background:linear-gradient(135deg,#052E16,#166534);
    position:relative;overflow:hidden;
">
    <div style="
        position:absolute;inset:0;
        background:url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Ccircle cx=\'30\' cy=\'30\' r=\'1\' fill=\'rgba(255,255,255,0.05)\'/%3E%3C/svg%3E');
        background-size:60px 60px;pointer-events:none;
    "></div>
    <div style="max-width:600px;margin:0 auto;position:relative;z-index:1">
        <h2 style="
            font-family:'Syne',sans-serif;
            font-size:clamp(28px,4vw,44px);
            color:white;font-weight:800;margin-bottom:16px;
        ">
            Siap Mulai Perjalanan Belajarmu?
        </h2>
        <p style="color:rgba(255,255,255,.75);font-size:17px;margin-bottom:36px;line-height:1.7">
            Bergabung dengan 50.000+ peserta yang sudah merasakan manfaat Poroz Institut.
            Daftar sekarang dan mulai belajar hari ini!
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" style="
                background:white;color:#166534;
                font-weight:700;font-size:15px;
                padding:14px 28px;border-radius:12px;
                text-decoration:none;transition:all .2s;
                box-shadow:0 4px 20px rgba(0,0,0,.2);
            "
            onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 28px rgba(0,0,0,.25)'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 20px rgba(0,0,0,.2)'">
                Daftar Sekarang — Gratis!
            </a>
            <a href="{{ route('courses.index') }}" style="
                background:rgba(255,255,255,.1);
                border:1.5px solid rgba(255,255,255,.3);
                color:white;font-weight:600;font-size:15px;
                padding:13px 28px;border-radius:12px;
                text-decoration:none;transition:all .2s;
            "
            onmouseover="this.style.background='rgba(255,255,255,.2)'"
            onmouseout="this.style.background='rgba(255,255,255,.1)'">
                Lihat Kursus
            </a>
        </div>
    </div>
</section>

@endsection