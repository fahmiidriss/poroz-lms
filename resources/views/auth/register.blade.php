{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — Poroz Institut</title>
<!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<script src="https://cdn.tailwindcss.com"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#F0FDF4}

.top-bar{
    background:linear-gradient(90deg,#166534,#15803D);
    padding:9px 24px;
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;
}
.top-bar-item{display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500}
.top-bar-right{display:flex;align-items:center;gap:20px}

.navbar{
    background:white;border-bottom:2px solid #DCFCE7;
    padding:12px 24px;display:flex;align-items:center;justify-content:space-between;
    box-shadow:0 2px 12px rgba(22,101,52,.07);
}
.logo-text .poroz{font-family:'Syne',sans-serif;font-size:26px;font-weight:900;color:#166534}
.logo-text .z{color:#D97706}
.logo-text .tagline{font-size:10px;color:#64748B;font-weight:500;letter-spacing:.5px;display:block;margin-top:-2px}
.nav-back{
    display:flex;align-items:center;gap:6px;color:#166534;font-size:14px;font-weight:600;
    text-decoration:none;border:1.5px solid #DCFCE7;padding:7px 14px;border-radius:8px;transition:all .2s;
}
.nav-back:hover{background:#F0FDF4;border-color:#86EFAC}

.main-wrap{min-height:calc(100vh - 110px);display:grid;grid-template-columns:1fr 1.3fr}

.left-panel{
    background:linear-gradient(160deg,#052E16 0%,#166534 50%,#15803D 100%);
    padding:48px;display:flex;flex-direction:column;justify-content:center;
    position:relative;overflow:hidden;
}
.left-panel::before{
    content:'';position:absolute;inset:0;
    background:url("data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='50' cy='50' r='40' fill='none' stroke='rgba(255,255,255,0.03)' stroke-width='1'/%3E%3C/svg%3E");
    background-size:100px 100px;
}
.ornament{position:absolute;top:20px;right:20px;opacity:.1;font-size:100px;pointer-events:none}
.left-content{position:relative;z-index:1}
.left-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.9);padding:7px 16px;border-radius:50px;font-size:13px;font-weight:500;margin-bottom:24px;
}
.left-badge span{color:#FCD34D}
.left-title{font-family:'Syne',sans-serif;font-size:clamp(24px,3vw,36px);font-weight:800;color:white;line-height:1.2;margin-bottom:16px}
.left-title em{font-style:normal;color:#86EFAC}
.left-desc{color:rgba(255,255,255,.75);font-size:14px;line-height:1.8;margin-bottom:28px}

.steps{display:flex;flex-direction:column;gap:14px;margin-bottom:28px}
.step-item{display:flex;align-items:center;gap:14px}
.step-num{
    width:34px;height:34px;border-radius:50%;
    background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);
    display:flex;align-items:center;justify-content:center;
    font-family:'Syne',sans-serif;font-size:14px;font-weight:800;color:white;flex-shrink:0;
}
.step-text{font-size:13.5px;color:rgba(255,255,255,.85);font-weight:500}

.benefits{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.benefit-item{
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);
    border-radius:12px;padding:12px;display:flex;align-items:center;gap:10px;
}
.benefit-icon{font-size:18px}
.benefit-text{font-size:12px;color:rgba(255,255,255,.8);font-weight:500;line-height:1.4}

.right-panel{
    background:white;display:flex;align-items:flex-start;justify-content:center;
    padding:40px 40px;overflow-y:auto;
}
.form-box{width:100%;max-width:440px;padding:8px 0}
.form-header{margin-bottom:24px}
.form-title{font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:#166534;margin-bottom:6px}
.form-subtitle{font-size:14px;color:#64748B;line-height:1.6}

.form-group{margin-bottom:16px}
.form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.form-label span{color:#DC2626}
.input-wrap{position:relative}
.input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:15px;pointer-events:none}
.form-input{
    width:100%;padding:11px 14px 11px 40px;
    border:1.5px solid #E5E7EB;border-radius:11px;
    font-size:14px;font-family:'DM Sans',sans-serif;color:#111827;outline:none;transition:all .2s;background:white;
}
.form-input:focus{border-color:#16A34A;box-shadow:0 0 0 3px rgba(22,163,74,.1)}
.form-input::placeholder{color:#9CA3AF}
.form-input.no-icon{padding-left:14px}
.input-toggle{
    position:absolute;right:12px;top:50%;transform:translateY(-50%);
    background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:15px;padding:4px;
}
.input-toggle:hover{color:#166534}

.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Password Strength */
.strength-bar{display:flex;gap:4px;margin-top:6px}
.strength-seg{height:4px;flex:1;border-radius:2px;background:#E5E7EB;transition:background .3s}
.strength-seg.weak{background:#EF4444}
.strength-seg.medium{background:#F59E0B}
.strength-seg.strong{background:#16A34A}
.strength-text{font-size:11px;margin-top:4px}

/* Terms */
.terms-wrap{
    background:#F0FDF4;border:1px solid #DCFCE7;
    border-radius:11px;padding:14px;margin-bottom:18px;
}
.terms-label{display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:#374151;line-height:1.6}
.terms-label input{accent-color:#16A34A;width:16px;height:16px;margin-top:2px;flex-shrink:0}
.terms-label a{color:#166534;font-weight:600;text-decoration:none}
.terms-label a:hover{text-decoration:underline}

.btn-submit{
    width:100%;padding:13px;
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white;font-size:15px;font-weight:700;border:none;border-radius:12px;cursor:pointer;
    transition:all .2s;box-shadow:0 4px 20px rgba(22,163,74,.3);font-family:'DM Sans',sans-serif;
    display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-submit:hover{
    background:linear-gradient(135deg,#14532D,#15803D);
    transform:translateY(-1px);box-shadow:0 6px 24px rgba(22,163,74,.4);
}

.divider{display:flex;align-items:center;gap:12px;margin:16px 0}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#E5E7EB}
.divider span{font-size:12px;color:#9CA3AF;white-space:nowrap}

.switch-text{text-align:center;font-size:14px;color:#64748B;margin-top:14px}
.switch-link{color:#166534;font-weight:700;text-decoration:none}
.switch-link:hover{text-decoration:underline}

.error-msg{background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 14px;margin-bottom:14px}
.error-msg p{font-size:13px;color:#DC2626}

@media(max-width:900px){
    .main-wrap{grid-template-columns:1fr}
    .left-panel{display:none}
    .right-panel{padding:32px 20px;min-height:calc(100vh - 110px)}
}
</style>
</head>
<body>

{{-- Top Bar --}}
<div class="top-bar">
    <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap">
        <div class="top-bar-item"><span>✉</span> porozsmo@gmail.com</div>
        <div class="top-bar-item"><span>📍</span> Perkumpulan Organisasi Pengelola Zakat</div>
    </div>
    <div class="top-bar-right">
        <div class="top-bar-item"><span>📷</span> poroz.official</div>
        <div class="top-bar-item"><span>📱</span> 6281288334547</div>
    </div>
</div>

{{-- Navbar --}}
<div class="navbar">
    <a href="{{ route('home') }}" style="text-decoration:none">
        @if(file_exists(public_path('images/poroz-logo.png')))
            <img src="{{ asset('images/poroz-logo.png') }}" alt="Poroz Institut" style="height:42px;width:auto">
        @else
        <div style="display:flex;flex-direction:column;line-height:1">
                <div style="font-family:'Syne',sans-serif;font-size:24px;font-weight:900;
                            display:flex;align-items:baseline;gap:0">
                    <span style="color:#166534;letter-spacing:-0.5px">PORO</span>
                    <span style="color:#D97706;letter-spacing:-0.5px">Z</span>
                </div>
                <span style="font-size:9px;font-weight:600;color:#64748B;
                             letter-spacing:2.5px;text-transform:uppercase;
                             margin-top:-2px">Institut</span>
            </div>
        @endif
    </a>
    <a href="{{ route('home') }}" class="nav-back">← Kembali ke Beranda</a>
</div>

{{-- Main --}}
<div class="main-wrap">

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="ornament">☪</div>
        <div class="left-content">
            <div class="left-badge"><span>✦</span> Bergabung Sekarang — Gratis!</div>
            <h1 class="left-title">Mulai Perjalanan<br><em>Belajarmu</em> Bersama Kami</h1>
            <p class="left-desc">
                Daftarkan diri dan akses ratusan kursus berkualitas dari instruktur terbaik.
                Raih sertifikat resmi dan tingkatkan karir profesionalmu.
            </p>

            {{-- Langkah --}}
            <div class="steps">
                <div style="font-size:12px;color:rgba(255,255,255,.6);font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px">
                    Cara Daftar
                </div>
                @foreach([
                    ['1','Isi form pendaftaran dengan data lengkap'],
                    ['2','Verifikasi email yang dikirim ke inbox kamu'],
                    ['3','Login dan pilih kursus yang kamu inginkan'],
                    ['4','Bayar & mulai belajar hari ini!'],
                ] as [$num,$text])
                <div class="step-item">
                    <div class="step-num">{{$num}}</div>
                    <div class="step-text">{{$text}}</div>
                </div>
                @endforeach
            </div>

            {{-- Keuntungan --}}
            <div class="benefits">
                @foreach([
                    ['🏆','Sertifikat Resmi'],
                    ['🎬','Video HD Streaming'],
                    ['📋','Ujian Online'],
                    ['🛡️','Garansi 30 Hari'],
                    ['📱','Akses Mobile'],
                    ['♾️','Akses Seumur Hidup'],
                ] as [$icon,$text])
                <div class="benefit-item">
                    <div class="benefit-icon">{{$icon}}</div>
                    <div class="benefit-text">{{$text}}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="form-box">

            <div class="form-header">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,#166534,#16A34A);
                                border-radius:12px;display:flex;align-items:center;justify-content:center;
                                font-size:20px;box-shadow:0 4px 12px rgba(22,163,74,.3)">
                        ✍️
                    </div>
                    <div style="font-size:11px;color:#D97706;font-weight:700;letter-spacing:1px;text-transform:uppercase">
                        Poroz Institut
                    </div>
                </div>
                <h1 class="form-title">Buat Akun Baru</h1>
                <p class="form-subtitle">Bergabung dengan 50.000+ peserta yang sudah belajar</p>
            </div>

            @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                <p>❌ {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" name="name" class="form-input"
                               value="{{ old('name') }}" placeholder="Nama lengkap kamu" required autofocus>
                    </div>
                    @error('name')<p style="color:#DC2626;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
                </div>

                {{-- Email & Phone --}}
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Email <span>*</span></label>
                        <div class="input-wrap">
                            <span class="input-icon">✉</span>
                            <input type="email" name="email" class="form-input"
                                   value="{{ old('email') }}" placeholder="nama@email.com" required>
                        </div>
                        @error('email')<p style="color:#DC2626;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <div class="input-wrap">
                            <span class="input-icon">📱</span>
                            <input type="tel" name="phone" class="form-input"
                                   value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>
                </div>

                {{-- Kota --}}
                <div class="form-group">
                    <label class="form-label">Kota / Domisili</label>
                    <div class="input-wrap">
                        <span class="input-icon">📍</span>
                        <input type="text" name="city" class="form-input"
                               value="{{ old('city') }}" placeholder="Contoh: Jakarta">
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label">Password <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" id="passInput" class="form-input"
                               placeholder="Min. 8 karakter" required
                               oninput="checkStrength(this.value)">
                        <button type="button" class="input-toggle" onclick="togglePass('passInput')">👁</button>
                    </div>
                    {{-- Strength bar --}}
                    <div class="strength-bar">
                        <div class="strength-seg" id="seg1"></div>
                        <div class="strength-seg" id="seg2"></div>
                        <div class="strength-seg" id="seg3"></div>
                        <div class="strength-seg" id="seg4"></div>
                    </div>
                    <p class="strength-text" id="strengthText" style="color:#9CA3AF"></p>
                    @error('password')<p style="color:#DC2626;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">🔐</span>
                        <input type="password" name="password_confirmation" id="passConfirm"
                               class="form-input" placeholder="Ulangi password" required
                               oninput="checkMatch()">
                        <button type="button" class="input-toggle" onclick="togglePass('passConfirm')">👁</button>
                    </div>
                    <p id="matchText" style="font-size:12px;margin-top:4px"></p>
                </div>

                {{-- Terms --}}
                <div class="terms-wrap">
                    <label class="terms-label">
                        <input type="checkbox" name="terms" id="termsCheck" required>
                        Saya menyetujui
                        <a href="#">Syarat & Ketentuan</a>
                        serta
                        <a href="#">Kebijakan Privasi</a>
                        Poroz Institut
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <span>🎓</span> Buat Akun Gratis
                </button>
            </form>

            <div class="divider"><span>sudah punya akun?</span></div>

            <div class="switch-text">
                <a href="{{ route('login') }}" class="switch-link">← Masuk ke Akun</a>
            </div>

        </div>
    </div>
</div>

<script>
function togglePass(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

function checkStrength(val) {
    const segs = [document.getElementById('seg1'),document.getElementById('seg2'),
                  document.getElementById('seg3'),document.getElementById('seg4')];
    const txt = document.getElementById('strengthText');
    segs.forEach(s => { s.className = 'strength-seg'; });

    let score = 0;
    if (val.length >= 8)   score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const colors = ['','weak','medium','medium','strong'];
    const labels = ['','Lemah','Cukup','Baik','Kuat'];
    const textColors = ['','#EF4444','#F59E0B','#16A34A','#166534'];

    for (let i = 0; i < score; i++) {
        segs[i].classList.add(colors[score]);
    }
    txt.textContent = score > 0 ? 'Kekuatan: ' + labels[score] : '';
    txt.style.color = textColors[score];
}

function checkMatch() {
    const p1  = document.getElementById('passInput').value;
    const p2  = document.getElementById('passConfirm').value;
    const txt = document.getElementById('matchText');
    if (!p2) { txt.textContent = ''; return; }
    if (p1 === p2) {
        txt.textContent = '✅ Password cocok';
        txt.style.color = '#16A34A';
    } else {
        txt.textContent = '❌ Password tidak cocok';
        txt.style.color = '#EF4444';
    }
}
</script>
</body>
</html>