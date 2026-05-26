{{-- resources/views/about/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Tentang Kami — Poroz Institut')

@section('content')

{{-- ═══ HERO ═══════════════════════════════════════════ --}}
<section style="
    background: linear-gradient(135deg, #052E16 0%, #166534 45%, #15803D 75%, #16A34A 100%);
    padding: 90px 24px 80px;
    position: relative;
    overflow: hidden;
    text-align: center;
">
    <div style="position:absolute;inset:0;
        background-image:radial-gradient(circle,rgba(255,255,255,.05) 1px,transparent 1px);
        background-size:40px 40px;pointer-events:none"></div>
    <div style="position:absolute;top:10px;right:40px;font-size:120px;
        color:rgba(255,255,255,.04);pointer-events:none;line-height:1">☪</div>
    <div style="position:absolute;bottom:-60px;left:-60px;width:220px;height:220px;
        border-radius:50%;background:rgba(255,255,255,.03);pointer-events:none"></div>

    <div style="max-width:700px;margin:0 auto;position:relative;z-index:1">
        <div style="
            display:inline-flex;align-items:center;gap:8px;
            background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
            color:white;padding:7px 18px;border-radius:50px;
            font-size:13px;font-weight:600;margin-bottom:24px;
        ">
            <span style="color:#FCD34D">☪</span> Poroz Institut — Tentang Kami
        </div>
        <h1 style="
            font-family:'Syne',sans-serif;font-size:clamp(36px,5vw,56px);
            font-weight:800;color:white;line-height:1.1;margin-bottom:20px;
        ">
            Membangun Generasi<br>
            <span style="color:#86EFAC">Cerdas & Berakhlak</span>
        </h1>
        <p style="color:rgba(255,255,255,.8);font-size:17px;line-height:1.75;margin-bottom:36px">
            Poroz Institut adalah platform pelatihan online yang mengintegrasikan
            nilai-nilai Islami dengan keterampilan profesional terkini untuk memberdayakan
            umat menuju kemandirian dan kesuksesan.
        </p>
        <div style="display:flex;justify-content:center;gap:28px;flex-wrap:wrap">
            @foreach([['50K+','Peserta'],['200+','Kursus'],['98%','Kepuasan'],['5K+','Sertifikat']] as [$n,$l])
            <div style="text-align:center">
                <span style="font-family:'Syne',sans-serif;font-size:30px;font-weight:800;color:white;display:block">{{$n}}</span>
                <span style="font-size:13px;color:rgba(255,255,255,.65)">{{$l}}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ SIAPA KAMI ═══════════════════════════════════════ --}}
<section style="padding:80px 24px;background:white">
    <div style="max-width:1100px;margin:0 auto">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">

            {{-- Kiri --}}
            <div>
                <div style="
                    display:inline-flex;align-items:center;gap:8px;
                    background:#F0FDF4;color:#166534;padding:7px 16px;
                    border-radius:50px;font-size:13px;font-weight:600;
                    border:1px solid #DCFCE7;margin-bottom:16px;
                ">🏫 Siapa Kami</div>
                <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,3.5vw,40px);
                    font-weight:800;color:#052E16;margin-bottom:18px;line-height:1.2">
                    Platform Pelatihan Online<br>
                    <span style="color:#166534">Berbasis Nilai Islami</span>
                </h2>
                <p style="font-size:15px;color:#475569;line-height:1.8;margin-bottom:16px">
                    Poroz Institut lahir dari kepedulian terhadap kebutuhan umat akan pendidikan
                    berkualitas yang tidak hanya fokus pada skill teknis, tetapi juga membangun
                    karakter dan akhlak yang baik.
                </p>
                <p style="font-size:15px;color:#475569;line-height:1.8;margin-bottom:24px">
                    Kami percaya bahwa ilmu dan iman harus berjalan berdampingan.
                    Setiap materi yang kami hadirkan dirancang dengan memperhatikan
                    nilai-nilai Islami tanpa mengorbankan kualitas dan relevansi industri.
                </p>
                <div style="display:flex;flex-direction:column;gap:12px">
                    @foreach([
                        ['✅','Didirikan oleh praktisi pendidikan Islam berpengalaman'],
                        ['✅','Kurikulum sesuai standar industri & nilai-nilai Islami'],
                        ['✅','Instruktur bersertifikat dengan pengalaman nyata'],
                        ['✅','Komunitas belajar aktif lebih dari 50.000 peserta'],
                    ] as [$icon,$text])
                    <div style="display:flex;align-items:center;gap:12px">
                        <span style="font-size:18px">{{$icon}}</span>
                        <span style="font-size:14px;color:#374151;font-weight:500">{{$text}}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Kanan --}}
            <div>
                <div style="background:linear-gradient(135deg,#052E16,#166534);
                    border-radius:24px;padding:36px;color:white;position:relative;overflow:hidden">
                    <div style="position:absolute;top:-20px;right:-20px;font-size:100px;
                        opacity:.08;pointer-events:none">☪</div>
                    <div style="position:relative;z-index:1">
                        <div style="font-size:42px;margin-bottom:12px">🕌</div>
                        <h3 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;
                            color:#86EFAC;margin-bottom:12px">Visi Kami</h3>
                        <p style="color:rgba(255,255,255,.85);font-size:15px;line-height:1.75;margin-bottom:24px">
                            Menjadi platform pelatihan online terdepan di Indonesia yang melahirkan
                            generasi Muslim yang cerdas, terampil, dan berakhlak mulia.
                        </p>
                        <div style="border-top:1px solid rgba(255,255,255,.15);padding-top:20px">
                            <h3 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;
                                color:#FCD34D;margin-bottom:12px">Misi Kami</h3>
                            <div style="display:flex;flex-direction:column;gap:10px">
                                @foreach([
                                    'Menyediakan pelatihan berkualitas dengan harga terjangkau',
                                    'Mengintegrasikan nilai Islami dalam setiap materi',
                                    'Membangun ekosistem belajar yang suportif dan inklusif',
                                    'Menghasilkan lulusan siap kerja dan berkarya',
                                ] as $i => $m)
                                <div style="display:flex;align-items:flex-start;gap:10px">
                                    <span style="background:rgba(255,255,255,.1);color:#86EFAC;
                                        width:24px;height:24px;border-radius:50%;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:11px;font-weight:700;flex-shrink:0;margin-top:1px">
                                        {{$i+1}}
                                    </span>
                                    <span style="color:rgba(255,255,255,.8);font-size:14px;line-height:1.6">
                                        {{$m}}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══ NILAI-NILAI ══════════════════════════════════════ --}}
<section style="padding:80px 24px;background:#F0FDF4">
    <div style="max-width:1100px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <div style="display:inline-flex;align-items:center;gap:8px;
                background:white;color:#166534;padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;border:1px solid #DCFCE7;margin-bottom:14px">
                💎 Nilai-Nilai Kami
            </div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,40px);
                font-weight:800;color:#052E16;margin-bottom:12px">
                Landasan yang Kami Pegang
            </h2>
            <p style="font-size:16px;color:#64748B;max-width:520px;margin:0 auto;line-height:1.7">
                Setiap keputusan dan langkah kami berlandaskan nilai-nilai berikut
            </p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px">
            @foreach([
                ['🌿','Integritas','Kami berkomitmen pada kejujuran dan transparansi dalam setiap aspek layanan kami.'],
                ['📚','Ilmu','Kami percaya bahwa menuntut ilmu adalah ibadah yang harus terus dijaga dan dikembangkan.'],
                ['🤝','Ukhuwah','Kami membangun komunitas belajar yang penuh rasa persaudaraan dan saling mendukung.'],
                ['⭐','Ihsan','Kami selalu berusaha memberikan yang terbaik, karena Allah melihat setiap amal kita.'],
                ['🎯','Amanah','Kami bertanggung jawab penuh atas kepercayaan yang diberikan peserta kepada kami.'],
                ['🌱','Tumbuh','Kami terus berinovasi dan berkembang demi memberikan pengalaman belajar terbaik.'],
            ] as [$icon,$title,$desc])
            <div style="background:white;border-radius:16px;padding:26px;
                border:1.5px solid #DCFCE7;transition:all .25s;cursor:default"
                onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(22,101,52,.1)';this.style.borderColor='#86EFAC'"
                onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#DCFCE7'">
                <div style="font-size:36px;margin-bottom:14px">{{$icon}}</div>
                <div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;
                    color:#052E16;margin-bottom:10px">{{$title}}</div>
                <p style="font-size:14px;color:#475569;line-height:1.75;margin:0">{{$desc}}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ TIM KAMI ══════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:white">
    <div style="max-width:1100px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <div style="display:inline-flex;align-items:center;gap:8px;
                background:#F0FDF4;color:#166534;padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;border:1px solid #DCFCE7;margin-bottom:14px">
                👥 Tim Kami
            </div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,40px);
                font-weight:800;color:#052E16;margin-bottom:12px">
                Instruktur Terbaik Kami
            </h2>
            <p style="font-size:16px;color:#64748B;max-width:520px;margin:0 auto;line-height:1.7">
                Belajar dari para praktisi industri aktif yang berpengalaman dan terpercaya
            </p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:24px">
            @foreach([
                ['BS','Dr. Budi Santoso','Data Science & AI','linear-gradient(135deg,#166534,#16A34A)','15 Tahun','⭐ 4.9',
                 'Expert Data Science dengan pengalaman di perusahaan Fortune 500. PhD dari ITB.'],
                ['CD','Citra Dewi','UI/UX Design','linear-gradient(135deg,#D97706,#B45309)','10 Tahun','⭐ 4.8',
                 'Senior UI/UX Designer yang telah merancang produk untuk 50+ perusahaan startup.'],
                ['EP','Eko Prasetya','Digital Marketing','linear-gradient(135deg,#0D9488,#0F766E)','12 Tahun','⭐ 4.9',
                 'Digital Marketing Expert dengan track record meningkatkan omzet bisnis hingga 500%.'],
                ['FH','Fajri Hidayat','Web Development','linear-gradient(135deg,#7C3AED,#4C1D95)','8 Tahun','⭐ 4.7',
                 'Full-stack developer yang telah membangun 100+ aplikasi web skala enterprise.'],
            ] as [$av,$name,$role,$grad,$exp,$rating,$bio])
            <div style="background:white;border-radius:20px;border:1.5px solid #E8F5E9;
                overflow:hidden;transition:all .25s"
                onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(22,101,52,.1)';this.style.borderColor='#BBF7D0'"
                onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#E8F5E9'">
                {{-- Header --}}
                <div style="background:{{$grad}};padding:32px 24px;text-align:center;position:relative">
                    <div style="position:absolute;top:10px;right:14px;
                        background:rgba(255,255,255,.15);color:white;
                        font-size:12px;font-weight:700;padding:4px 10px;border-radius:50px">
                        {{$rating}}
                    </div>
                    <div style="width:72px;height:72px;border-radius:50%;
                        background:rgba(255,255,255,.2);border:3px solid rgba(255,255,255,.4);
                        margin:0 auto 12px;display:flex;align-items:center;justify-content:center;
                        font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:white">
                        {{$av}}
                    </div>
                    <div style="font-family:'Syne',sans-serif;font-size:17px;font-weight:800;color:white">
                        {{$name}}
                    </div>
                    <div style="font-size:13px;color:rgba(255,255,255,.8);margin-top:4px">
                        {{$role}}
                    </div>
                </div>
                {{-- Body --}}
                <div style="padding:20px">
                    <div style="display:flex;justify-content:center;margin-bottom:14px">
                        <span style="background:#F0FDF4;color:#166534;font-size:12px;
                            font-weight:700;padding:5px 12px;border-radius:50px;
                            border:1px solid #DCFCE7">
                            🏆 Pengalaman {{$exp}}
                        </span>
                    </div>
                    <p style="font-size:13.5px;color:#475569;line-height:1.7;
                        text-align:center;margin:0">{{$bio}}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ PENGHARGAAN & PENCAPAIAN ═══════════════════════ --}}
<section style="padding:80px 24px;background:#F0FDF4">
    <div style="max-width:1100px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <div style="display:inline-flex;align-items:center;gap:8px;
                background:white;color:#166534;padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;border:1px solid #DCFCE7;margin-bottom:14px">
                🏆 Pencapaian
            </div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,40px);
                font-weight:800;color:#052E16">
                Perjalanan & Pencapaian Kami
            </h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px">
            @foreach([
                ['🏅','2022','Platform diluncurkan','Poroz Institut resmi diluncurkan dengan 10 kursus perdana'],
                ['📈','2023','10.000 Peserta','Mencapai milestone 10.000 peserta aktif dalam setahun'],
                ['🌟','2024','Platform Terbaik','Meraih penghargaan Platform Edukasi Islam Terbaik Indonesia'],
                ['🚀','2025','50.000 Peserta','Komunitas tumbuh menjadi 50.000+ peserta dari seluruh Indonesia'],
            ] as [$icon,$year,$title,$desc])
            <div style="background:white;border-radius:16px;padding:24px;
                border:1.5px solid #DCFCE7;text-align:center;transition:all .25s"
                onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(22,101,52,.1)'"
                onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                <div style="font-size:36px;margin-bottom:8px">{{$icon}}</div>
                <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;
                    color:#166534;margin-bottom:6px">{{$year}}</div>
                <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;
                    color:#052E16;margin-bottom:8px">{{$title}}</div>
                <p style="font-size:13px;color:#64748B;line-height:1.7;margin:0">{{$desc}}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ KONTAK ════════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:white">
    <div style="max-width:1100px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <div style="display:inline-flex;align-items:center;gap:8px;
                background:#F0FDF4;color:#166534;padding:7px 16px;border-radius:50px;
                font-size:13px;font-weight:600;border:1px solid #DCFCE7;margin-bottom:14px">
                📞 Hubungi Kami
            </div>
            <h2 style="font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,40px);
                font-weight:800;color:#052E16;margin-bottom:12px">
                Ada Pertanyaan? Hubungi Kami
            </h2>
            <p style="font-size:16px;color:#64748B;max-width:480px;margin:0 auto;line-height:1.7">
                Tim kami siap membantu kamu setiap hari Senin–Jumat, 08.00–17.00 WIB
            </p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px;margin-bottom:48px">
            @foreach([
                ['✉️','Email','porozsmo@gmail.com','Hubungi via email untuk pertanyaan umum','mailto:porozsmo@gmail.com'],
                ['📱','WhatsApp','6281288334547','Chat langsung dengan tim support kami','https://wa.me/6281288334547'],
                ['📷','Instagram','@poroz.official','Ikuti kami untuk info kursus terbaru','https://instagram.com/poroz.official'],
                ['📍','Alamat','Jakarta, Indonesia','Perkumpulan Organisasi Pengelola Zakat','#'],
            ] as [$icon,$label,$value,$desc,$href])
            <a href="{{$href}}" style="
                background:#F0FDF4;border-radius:16px;padding:24px;
                border:1.5px solid #DCFCE7;text-align:center;
                text-decoration:none;display:block;transition:all .25s;
            "
            onmouseover="this.style.background='#DCFCE7';this.style.borderColor='#86EFAC';this.style.transform='translateY(-3px)'"
            onmouseout="this.style.background='#F0FDF4';this.style.borderColor='#DCFCE7';this.style.transform='none'">
                <div style="font-size:36px;margin-bottom:12px">{{$icon}}</div>
                <div style="font-family:'Syne',sans-serif;font-size:14px;font-weight:700;
                    color:#166534;margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em">
                    {{$label}}
                </div>
                <div style="font-size:14px;font-weight:600;color:#052E16;margin-bottom:6px">
                    {{$value}}
                </div>
                <p style="font-size:12.5px;color:#64748B;margin:0">{{$desc}}</p>
            </a>
            @endforeach
        </div>

        {{-- Form Kontak --}}
        <div style="background:#F0FDF4;border-radius:24px;padding:40px;border:1.5px solid #DCFCE7;
            max-width:680px;margin:0 auto">
            <h3 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;
                color:#052E16;margin-bottom:6px;text-align:center">Kirim Pesan</h3>
            <p style="font-size:14px;color:#64748B;text-align:center;margin-bottom:28px">
                Kami akan membalas dalam 1×24 jam kerja
            </p>
            <form id="contactForm" onsubmit="handleContact(event)">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px">
                            Nama Lengkap
                        </label>
                        <input type="text" placeholder="Ahmad Fauzi" required
                            style="width:100%;padding:12px 14px;border:1.5px solid #DCFCE7;
                                border-radius:12px;font-size:14px;outline:none;
                                font-family:'DM Sans',sans-serif;background:white;transition:all .2s"
                            onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                            onblur="this.style.borderColor='#DCFCE7';this.style.boxShadow='none'">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px">
                            Email
                        </label>
                        <input type="email" placeholder="nama@email.com" required
                            style="width:100%;padding:12px 14px;border:1.5px solid #DCFCE7;
                                border-radius:12px;font-size:14px;outline:none;
                                font-family:'DM Sans',sans-serif;background:white;transition:all .2s"
                            onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                            onblur="this.style.borderColor='#DCFCE7';this.style.boxShadow='none'">
                    </div>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px">
                        Subjek
                    </label>
                    <input type="text" placeholder="Pertanyaan tentang kursus..." required
                        style="width:100%;padding:12px 14px;border:1.5px solid #DCFCE7;
                            border-radius:12px;font-size:14px;outline:none;
                            font-family:'DM Sans',sans-serif;background:white;transition:all .2s"
                        onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                        onblur="this.style.borderColor='#DCFCE7';this.style.boxShadow='none'">
                </div>
                <div style="margin-bottom:24px">
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px">
                        Pesan
                    </label>
                    <textarea rows="4" placeholder="Tuliskan pesan kamu di sini..." required
                        style="width:100%;padding:12px 14px;border:1.5px solid #DCFCE7;
                            border-radius:12px;font-size:14px;outline:none;resize:vertical;
                            font-family:'DM Sans',sans-serif;background:white;transition:all .2s"
                        onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                        onblur="this.style.borderColor='#DCFCE7';this.style.boxShadow='none'"></textarea>
                </div>
                <button type="submit" id="contactBtn" style="
                    width:100%;padding:14px;
                    background:linear-gradient(135deg,#166534,#16A34A);
                    color:white;font-size:15px;font-weight:700;
                    border:none;border-radius:12px;cursor:pointer;
                    font-family:'DM Sans',sans-serif;transition:all .2s;
                    box-shadow:0 4px 16px rgba(22,163,74,.3);
                "
                onmouseover="this.style.background='linear-gradient(135deg,#14532D,#15803D)';this.style.transform='translateY(-1px)'"
                onmouseout="this.style.background='linear-gradient(135deg,#166534,#16A34A)';this.style.transform='none'">
                    📨 Kirim Pesan
                </button>
            </form>
            <div id="successMsg" style="display:none;text-align:center;padding:24px">
                <div style="font-size:48px;margin-bottom:12px">✅</div>
                <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:#166534;margin-bottom:8px">
                    Pesan Terkirim!
                </div>
                <p style="font-size:14px;color:#64748B">Kami akan membalas dalam 1×24 jam kerja. Terima kasih!</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══ QUOTE ISLAMI ══════════════════════════════════════ --}}
<section style="padding:60px 24px;background:linear-gradient(135deg,#166534,#15803D);text-align:center">
    <div style="max-width:650px;margin:0 auto">
        <div style="font-size:48px;opacity:.5;margin-bottom:16px">☪</div>
        <p style="font-family:'Syne',sans-serif;font-size:clamp(18px,3vw,26px);
            font-weight:700;color:white;line-height:1.6;margin-bottom:12px;font-style:italic">
            "Barang siapa menempuh jalan untuk mencari ilmu, maka Allah akan memudahkan
            baginya jalan menuju surga."
        </p>
        <p style="font-size:14px;color:rgba(255,255,255,.7);font-weight:500">— HR. Muslim</p>
    </div>
</section>

{{-- ═══ CTA ════════════════════════════════════════════════ --}}
<section style="padding:72px 24px;text-align:center;background:linear-gradient(135deg,#052E16,#166534);position:relative;overflow:hidden">
    <div style="position:absolute;inset:0;
        background-image:radial-gradient(circle,rgba(255,255,255,.04) 1px,transparent 1px);
        background-size:50px 50px;pointer-events:none"></div>
    <div style="max-width:560px;margin:0 auto;position:relative;z-index:1">
        <h2 style="font-family:'Syne',sans-serif;font-size:clamp(26px,4vw,42px);
            color:white;font-weight:800;margin-bottom:14px">
            Bergabung Bersama Kami!
        </h2>
        <p style="color:rgba(255,255,255,.75);font-size:16px;margin-bottom:32px;line-height:1.7">
            Jadilah bagian dari komunitas belajar Islami terbesar di Indonesia
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" style="
                background:white;color:#166634;font-weight:700;
                font-size:15px;padding:14px 28px;border-radius:12px;
                text-decoration:none;transition:all .2s;
                box-shadow:0 4px 20px rgba(0,0,0,.2);
            "
            onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 28px rgba(0,0,0,.25)'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 20px rgba(0,0,0,.2)'">
                Daftar Sekarang — Gratis!
            </a>
            <a href="{{ route('courses.index') }}" style="
                background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.3);
                color:white;font-weight:600;font-size:15px;
                padding:13px 28px;border-radius:12px;text-decoration:none;transition:all .2s;
            "
            onmouseover="this.style.background='rgba(255,255,255,.2)'"
            onmouseout="this.style.background='rgba(255,255,255,.1)'">
                Lihat Kursus
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
function handleContact(e) {
    e.preventDefault();
    const btn = document.getElementById('contactBtn');
    btn.disabled = true;
    btn.textContent = '⏳ Mengirim...';
    setTimeout(() => {
        document.getElementById('contactForm').style.display = 'none';
        document.getElementById('successMsg').style.display = 'block';
    }, 1200);
}
</script>
@endpush

@endsection