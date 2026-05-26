{{-- resources/views/contact/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kontak — Poroz Institut')

@section('content')

{{-- ═══ HERO ═══════════════════════════════════════════ --}}
<section style="
    background: linear-gradient(135deg, #052E16 0%, #166534 45%, #15803D 75%, #16A34A 100%);
    padding: 80px 24px 72px;
    position: relative;
    overflow: hidden;
    text-align: center;
">
    <div style="position:absolute;inset:0;
        background-image:radial-gradient(circle,rgba(255,255,255,.05) 1px,transparent 1px);
        background-size:40px 40px;pointer-events:none"></div>
    <div style="position:absolute;top:10px;right:40px;font-size:100px;
        color:rgba(255,255,255,.04);pointer-events:none;line-height:1">☪</div>

    <div style="max-width:620px;margin:0 auto;position:relative;z-index:1">
        <div style="
            display:inline-flex;align-items:center;gap:8px;
            background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
            color:white;padding:7px 18px;border-radius:50px;
            font-size:13px;font-weight:600;margin-bottom:22px;
        ">
            <span style="color:#FCD34D">📞</span> Hubungi Kami
        </div>
        <h1 style="
            font-family:'Syne',sans-serif;font-size:clamp(32px,5vw,50px);
            font-weight:800;color:white;line-height:1.1;margin-bottom:18px;
        ">
            Ada Pertanyaan?<br>
            <span style="color:#86EFAC">Kami Siap Membantu!</span>
        </h1>
        <p style="color:rgba(255,255,255,.8);font-size:16px;line-height:1.75">
            Tim kami siap membantu kamu setiap hari Senin–Jumat,
            pukul 08.00–17.00 WIB. Jangan ragu untuk menghubungi kami!
        </p>
    </div>
</section>

{{-- ═══ INFO KONTAK ══════════════════════════════════════ --}}
<section style="padding:64px 24px;background:#F0FDF4">
    <div style="max-width:1100px;margin:0 auto">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px">
            @foreach([
                ['✉️','Email','porozsmo@gmail.com','Hubungi via email','mailto:porozsmo@gmail.com','Balas dalam 1×24 jam'],
                ['📱','WhatsApp','6281288334547','Chat langsung support','https://wa.me/6281288334547','Respon cepat'],
                ['📷','Instagram','@poroz.official','Update & info kursus','https://instagram.com/poroz.official','Follow kami'],
                ['📍','Lokasi','Jakarta, Indonesia','Perkumpulan Organisasi<br>Pengelola Zakat','#','Kantor Pusat'],
            ] as [$icon,$label,$value,$desc,$href,$badge])
            <a href="{{ $href }}" style="
                background:white;border-radius:18px;padding:26px 22px;
                border:1.5px solid #DCFCE7;text-align:center;
                text-decoration:none;display:block;transition:all .25s;
                box-shadow:0 2px 12px rgba(22,101,52,.05);
            "
            onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 36px rgba(22,101,52,.12)';this.style.borderColor='#86EFAC'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 2px 12px rgba(22,101,52,.05)';this.style.borderColor='#DCFCE7'">
                <div style="font-size:40px;margin-bottom:14px">{{ $icon }}</div>
                <div style="
                    display:inline-block;background:#F0FDF4;color:#166534;
                    font-size:11px;font-weight:700;padding:3px 10px;
                    border-radius:50px;border:1px solid #DCFCE7;margin-bottom:10px;
                ">{{ $badge }}</div>
                <div style="font-family:'Syne',sans-serif;font-size:13px;font-weight:700;
                    color:#166534;margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em">
                    {{ $label }}
                </div>
                <div style="font-size:14px;font-weight:700;color:#052E16;margin-bottom:5px">
                    {{ $value }}
                </div>
                <p style="font-size:12.5px;color:#64748B;margin:0;line-height:1.6">
                    {!! $desc !!}
                </p>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ FORM + JAM OPERASIONAL ══════════════════════════ --}}
<section style="padding:64px 24px;background:white">
    <div style="max-width:1100px;margin:0 auto">
        <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:48px;align-items:start">

            {{-- FORM KONTAK --}}
            <div>
                <div style="margin-bottom:28px">
                    <div style="
                        display:inline-flex;align-items:center;gap:8px;
                        background:#F0FDF4;color:#166534;padding:6px 14px;
                        border-radius:50px;font-size:13px;font-weight:600;
                        border:1px solid #DCFCE7;margin-bottom:14px;
                    ">📨 Form Pesan</div>
                    <h2 style="font-family:'Syne',sans-serif;font-size:clamp(24px,3vw,34px);
                        font-weight:800;color:#052E16;margin-bottom:10px">
                        Kirim Pesan ke Kami
                    </h2>
                    <p style="font-size:15px;color:#64748B;line-height:1.75">
                        Isi formulir di bawah dan kami akan membalas dalam 1×24 jam kerja
                    </p>
                </div>

                {{-- Flash Success --}}
                @if(session('contact_success'))
                <div style="background:#DCFCE7;border:1px solid #86EFAC;border-radius:14px;
                            padding:18px;margin-bottom:24px;display:flex;align-items:center;gap:12px">
                    <span style="font-size:28px">✅</span>
                    <div>
                        <div style="font-weight:700;color:#166534;font-size:15px">Pesan Terkirim!</div>
                        <div style="font-size:13px;color:#166534;opacity:.8">
                            Kami akan membalas dalam 1×24 jam kerja. Terima kasih!
                        </div>
                    </div>
                </div>
                @endif

                @if($errors->any())
                <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:14px;
                            padding:14px 18px;margin-bottom:20px">
                    @foreach($errors->all() as $error)
                    <p style="font-size:13px;color:#DC2626;margin:0">❌ {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" id="contactForm">
                    @csrf

                    {{-- Nama & Email --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;
                                color:#374151;margin-bottom:7px">
                                Nama Lengkap <span style="color:#DC2626">*</span>
                            </label>
                            <div style="position:relative">
                                <span style="position:absolute;left:13px;top:50%;
                                    transform:translateY(-50%);color:#9CA3AF;font-size:15px">👤</span>
                                <input type="text" name="name"
                                       value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}"
                                       placeholder="Ahmad Fauzi" required
                                       style="width:100%;padding:11px 14px 11px 38px;
                                           border:1.5px solid #E5E7EB;border-radius:12px;
                                           font-size:14px;font-family:'DM Sans',sans-serif;
                                           color:#111827;outline:none;transition:all .2s;"
                                       onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                                       onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">
                            </div>
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;
                                color:#374151;margin-bottom:7px">
                                Email <span style="color:#DC2626">*</span>
                            </label>
                            <div style="position:relative">
                                <span style="position:absolute;left:13px;top:50%;
                                    transform:translateY(-50%);color:#9CA3AF;font-size:15px">✉</span>
                                <input type="email" name="email"
                                       value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}"
                                       placeholder="nama@email.com" required
                                       style="width:100%;padding:11px 14px 11px 38px;
                                           border:1.5px solid #E5E7EB;border-radius:12px;
                                           font-size:14px;font-family:'DM Sans',sans-serif;
                                           color:#111827;outline:none;transition:all .2s;"
                                       onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                                       onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">
                            </div>
                        </div>
                    </div>

                    {{-- No HP --}}
                    <div style="margin-bottom:16px">
                        <label style="display:block;font-size:13px;font-weight:600;
                            color:#374151;margin-bottom:7px">No. WhatsApp</label>
                        <div style="position:relative">
                            <span style="position:absolute;left:13px;top:50%;
                                transform:translateY(-50%);color:#9CA3AF;font-size:15px">📱</span>
                            <input type="tel" name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="08xx-xxxx-xxxx"
                                   style="width:100%;padding:11px 14px 11px 38px;
                                       border:1.5px solid #E5E7EB;border-radius:12px;
                                       font-size:14px;font-family:'DM Sans',sans-serif;
                                       color:#111827;outline:none;transition:all .2s;"
                                   onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                                   onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">
                        </div>
                    </div>

                    {{-- Topik --}}
                    <div style="margin-bottom:16px">
                        <label style="display:block;font-size:13px;font-weight:600;
                            color:#374151;margin-bottom:7px">
                            Topik <span style="color:#DC2626">*</span>
                        </label>
                        <div style="position:relative">
                            <span style="position:absolute;left:13px;top:50%;
                                transform:translateY(-50%);color:#9CA3AF;font-size:15px;pointer-events:none">📋</span>
                            <select name="topic" required style="
                                width:100%;padding:11px 14px 11px 38px;
                                border:1.5px solid #E5E7EB;border-radius:12px;
                                font-size:14px;font-family:'DM Sans',sans-serif;
                                color:#111827;outline:none;transition:all .2s;
                                background:white;appearance:none;cursor:pointer;"
                                onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                                onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">
                                <option value="">-- Pilih Topik --</option>
                                <option value="info_kursus" {{ old('topic')=='info_kursus'?'selected':'' }}>
                                    📚 Informasi Kursus
                                </option>
                                <option value="pembayaran" {{ old('topic')=='pembayaran'?'selected':'' }}>
                                    💳 Masalah Pembayaran
                                </option>
                                <option value="teknis" {{ old('topic')=='teknis'?'selected':'' }}>
                                    🔧 Masalah Teknis
                                </option>
                                <option value="sertifikat" {{ old('topic')=='sertifikat'?'selected':'' }}>
                                    🏆 Sertifikat
                                </option>
                                <option value="kerjasama" {{ old('topic')=='kerjasama'?'selected':'' }}>
                                    🤝 Kerjasama / Partnership
                                </option>
                                <option value="lainnya" {{ old('topic')=='lainnya'?'selected':'' }}>
                                    💬 Lainnya
                                </option>
                            </select>
                            <span style="position:absolute;right:14px;top:50%;
                                transform:translateY(-50%);color:#9CA3AF;
                                pointer-events:none;font-size:12px">▼</span>
                        </div>
                    </div>

                    {{-- Subjek --}}
                    <div style="margin-bottom:16px">
                        <label style="display:block;font-size:13px;font-weight:600;
                            color:#374151;margin-bottom:7px">
                            Subjek <span style="color:#DC2626">*</span>
                        </label>
                        <input type="text" name="subject"
                               value="{{ old('subject') }}"
                               placeholder="Tuliskan subjek pesan kamu..." required
                               style="width:100%;padding:11px 14px;
                                   border:1.5px solid #E5E7EB;border-radius:12px;
                                   font-size:14px;font-family:'DM Sans',sans-serif;
                                   color:#111827;outline:none;transition:all .2s;"
                               onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                               onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">
                    </div>

                    {{-- Pesan --}}
                    <div style="margin-bottom:22px">
                        <label style="display:block;font-size:13px;font-weight:600;
                            color:#374151;margin-bottom:7px">
                            Pesan <span style="color:#DC2626">*</span>
                        </label>
                        <textarea name="message" rows="5" required
                                  placeholder="Ceritakan apa yang ingin kamu tanyakan atau sampaikan..."
                                  style="width:100%;padding:11px 14px;
                                      border:1.5px solid #E5E7EB;border-radius:12px;
                                      font-size:14px;font-family:'DM Sans',sans-serif;
                                      color:#111827;outline:none;transition:all .2s;
                                      resize:vertical;min-height:130px;"
                                  onfocus="this.style.borderColor='#16A34A';this.style.boxShadow='0 0 0 3px rgba(22,163,74,.1)'"
                                  onblur="this.style.borderColor='#E5E7EB';this.style.boxShadow='none'">{{ old('message') }}</textarea>
                        <div style="text-align:right;font-size:12px;color:#9CA3AF;margin-top:4px">
                            Min. 20 karakter
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="submitBtn" style="
                        width:100%;padding:14px;
                        background:linear-gradient(135deg,#166534,#16A34A);
                        color:white;font-size:15px;font-weight:700;
                        border:none;border-radius:12px;cursor:pointer;
                        font-family:'DM Sans',sans-serif;transition:all .2s;
                        box-shadow:0 4px 16px rgba(22,163,74,.3);
                        display:flex;align-items:center;justify-content:center;gap:8px;
                    "
                    onmouseover="if(!this.disabled){this.style.background='linear-gradient(135deg,#14532D,#15803D)';this.style.transform='translateY(-1px)'}"
                    onmouseout="if(!this.disabled){this.style.background='linear-gradient(135deg,#166534,#16A34A)';this.style.transform='none'}">
                        <span id="btnIcon">📨</span>
                        <span id="btnText">Kirim Pesan</span>
                    </button>
                </form>
            </div>

            {{-- SIDEBAR KANAN --}}
            <div style="display:flex;flex-direction:column;gap:20px">

                {{-- Jam Operasional --}}
                <div style="background:#F0FDF4;border-radius:18px;padding:24px;border:1.5px solid #DCFCE7">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#166534,#16A34A);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px">
                            🕐
                        </div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:#052E16">
                            Jam Operasional
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:10px">
                        @foreach([
                            ['Senin – Jumat','08.00 – 17.00 WIB','✅ Buka'],
                            ['Sabtu','09.00 – 13.00 WIB','✅ Buka'],
                            ['Minggu & Libur Nasional','—','❌ Tutup'],
                        ] as [$day, $time, $status])
                        <div style="display:flex;justify-content:space-between;align-items:center;
                            padding:10px 12px;background:white;border-radius:10px;
                            border:1px solid #DCFCE7;">
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#052E16">{{ $day }}</div>
                                <div style="font-size:12px;color:#64748B">{{ $time }}</div>
                            </div>
                            <span style="font-size:12px;font-weight:600;
                                color:{{ str_contains($status,'✅') ? '#166534' : '#DC2626' }}">
                                {{ $status }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Response Time --}}
                <div style="background:white;border-radius:18px;padding:24px;border:1.5px solid #DCFCE7">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#D97706,#B45309);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px">
                            ⚡
                        </div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:#052E16">
                            Waktu Respons
                        </div>
                    </div>
                    @foreach([
                        ['💬','WhatsApp','< 1 jam','#DCFCE7','#166534'],
                        ['✉️','Email','< 24 jam','#FEF3C7','#D97706'],
                        ['📷','Instagram','< 3 jam','#DCFCE7','#166534'],
                    ] as [$icon,$channel,$time,$bg,$color])
                    <div style="display:flex;align-items:center;justify-content:space-between;
                        padding:9px 0;border-bottom:1px solid #F0FDF4;">
                        <span style="font-size:14px;color:#374151">{{ $icon }} {{ $channel }}</span>
                        <span style="background:{{ $bg }};color:{{ $color }};
                            font-size:12px;font-weight:700;padding:4px 10px;border-radius:50px">
                            {{ $time }}
                        </span>
                    </div>
                    @endforeach
                </div>

                {{-- FAQ --}}
                <div style="background:white;border-radius:18px;padding:24px;border:1.5px solid #DCFCE7">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#166534,#16A34A);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px">
                            ❓
                        </div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:#052E16">
                            FAQ Cepat
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        @foreach([
                            ['Bagaimana cara beli kursus?','Pilih kursus → Beli Sekarang → Transfer → Upload bukti → Tunggu verifikasi 1-3 jam.'],
                            ['Berapa lama verifikasi bayar?','Admin memverifikasi dalam 1-3 jam kerja setelah bukti transfer diterima.'],
                            ['Apakah ada garansi refund?','Ya! Garansi uang kembali 30 hari tanpa syarat jika tidak puas.'],
                            ['Bagaimana cara dapat sertifikat?','Selesaikan semua materi → ikut ujian → lulus minimal 75% → sertifikat aktif.'],
                        ] as [$q, $a])
                        <details style="border:1px solid #DCFCE7;border-radius:10px;overflow:hidden">
                            <summary style="padding:11px 14px;font-size:13px;font-weight:600;
                                color:#166534;cursor:pointer;list-style:none;
                                display:flex;align-items:center;justify-content:space-between;
                                background:#F0FDF4;">
                                {{ $q }}
                                <span style="font-size:12px;color:#9CA3AF;flex-shrink:0;margin-left:8px">▼</span>
                            </summary>
                            <div style="padding:12px 14px;font-size:13px;color:#475569;
                                line-height:1.7;background:white">
                                {{ $a }}
                            </div>
                        </details>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ═══ QUOTE ISLAMI ══════════════════════════════════════ --}}
<section style="padding:52px 24px;background:linear-gradient(135deg,#166534,#15803D);text-align:center">
    <div style="max-width:600px;margin:0 auto">
        <div style="font-size:40px;opacity:.5;margin-bottom:14px">☪</div>
        <p style="font-family:'Syne',sans-serif;font-size:clamp(16px,2.5vw,22px);
            font-weight:700;color:white;line-height:1.65;margin-bottom:10px;font-style:italic">
            "Dan tolong-menolonglah kamu dalam kebajikan dan takwa."
        </p>
        <p style="font-size:13px;color:rgba(255,255,255,.7)">— QS. Al-Maidah: 2</p>
    </div>
</section>

{{-- ═══ CTA ═════════════════════════════════════════════════ --}}
<section style="padding:64px 24px;text-align:center;
    background:linear-gradient(135deg,#052E16,#166534);position:relative;overflow:hidden">
    <div style="position:absolute;inset:0;
        background-image:radial-gradient(circle,rgba(255,255,255,.04) 1px,transparent 1px);
        background-size:50px 50px;pointer-events:none"></div>
    <div style="max-width:520px;margin:0 auto;position:relative;z-index:1">
        <h2 style="font-family:'Syne',sans-serif;font-size:clamp(24px,4vw,38px);
            color:white;font-weight:800;margin-bottom:12px">
            Siap Mulai Belajar?
        </h2>
        <p style="color:rgba(255,255,255,.75);font-size:16px;margin-bottom:30px;line-height:1.7">
            Jangan tunda lagi! Bergabung sekarang dan mulai perjalanan belajarmu bersama 50.000+ peserta.
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" style="
                background:white;color:#166534;font-weight:700;font-size:15px;
                padding:13px 28px;border-radius:12px;text-decoration:none;
                transition:all .2s;box-shadow:0 4px 20px rgba(0,0,0,.2);
            "
            onmouseover="this.style.transform='translateY(-2px)'"
            onmouseout="this.style.transform='none'">
                Daftar Gratis →
            </a>
            <a href="{{ route('courses.index') }}" style="
                background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.3);
                color:white;font-weight:600;font-size:15px;
                padding:12px 28px;border-radius:12px;text-decoration:none;transition:all .2s;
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
document.getElementById('contactForm').addEventListener('submit', function() {
    const btn     = document.getElementById('submitBtn');
    const btnIcon = document.getElementById('btnIcon');
    const btnText = document.getElementById('btnText');
    btn.disabled  = true;
    btn.style.opacity = '.75';
    btnIcon.textContent = '⏳';
    btnText.textContent = 'Mengirim pesan...';
});
</script>
@endpush

@endsection