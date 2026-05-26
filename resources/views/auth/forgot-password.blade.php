{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — Poroz Institut</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#F0FDF4}

/* Top Bar */
.top-bar{
    background:linear-gradient(90deg,#166534,#15803D);
    padding:9px 24px;display:flex;align-items:center;
    justify-content:space-between;flex-wrap:wrap;gap:8px;
}
.top-bar-item{
    display:flex;align-items:center;gap:7px;
    color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500;
}

/* Navbar */
.navbar{
    background:white;border-bottom:2px solid #DCFCE7;
    padding:12px 24px;display:flex;align-items:center;
    justify-content:space-between;
    box-shadow:0 2px 12px rgba(22,101,52,.07);
}
.logo-text .poroz{
    font-family:'Syne',sans-serif;font-size:26px;
    font-weight:900;color:#166534;letter-spacing:-0.5px;
}
.logo-text .z{color:#D97706}
.logo-text .tagline{
    font-size:10px;color:#64748B;font-weight:500;
    letter-spacing:.5px;display:block;margin-top:-2px;
}
.nav-back{
    display:flex;align-items:center;gap:6px;color:#166534;
    font-size:14px;font-weight:600;text-decoration:none;
    border:1.5px solid #DCFCE7;padding:7px 14px;
    border-radius:8px;transition:all .2s;
}
.nav-back:hover{background:#F0FDF4;border-color:#86EFAC}

/* Main Layout */
.main-wrap{
    min-height:calc(100vh - 110px);
    display:grid;grid-template-columns:1fr 1fr;
}

/* Left Panel */
.left-panel{
    background:linear-gradient(160deg,#052E16 0%,#166534 50%,#15803D 100%);
    padding:60px 48px;display:flex;flex-direction:column;
    justify-content:center;position:relative;overflow:hidden;
}
.left-panel::before{
    content:'';position:absolute;inset:0;
    background:url("data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.5' fill='rgba(255,255,255,0.05)'/%3E%3C/svg%3E");
    background-size:60px 60px;
}
.ornament{
    position:absolute;top:20px;right:20px;
    opacity:.12;font-size:80px;pointer-events:none;
}
.left-content{position:relative;z-index:1}
.left-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.9);padding:7px 16px;border-radius:50px;
    font-size:13px;font-weight:500;margin-bottom:28px;
}
.left-badge span{color:#FCD34D}
.left-title{
    font-family:'Syne',sans-serif;font-size:clamp(26px,3.5vw,40px);
    font-weight:800;color:white;line-height:1.15;margin-bottom:18px;
}
.left-title em{font-style:normal;color:#86EFAC}
.left-desc{
    color:rgba(255,255,255,.75);font-size:14.5px;
    line-height:1.8;margin-bottom:36px;
}

/* Tips Box */
.tips-box{
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);
    border-radius:16px;padding:20px;margin-bottom:24px;
}
.tips-title{
    color:rgba(255,255,255,.9);font-weight:700;
    font-size:13px;margin-bottom:14px;
    display:flex;align-items:center;gap:8px;
}
.tip-item{
    display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;
}
.tip-item:last-child{margin-bottom:0}
.tip-dot{
    width:6px;height:6px;border-radius:50%;
    background:#4ADE80;flex-shrink:0;margin-top:6px;
}
.tip-text{color:rgba(255,255,255,.75);font-size:13px;line-height:1.6}

/* Security Box */
.security-box{
    background:rgba(217,119,6,.15);border:1px solid rgba(217,119,6,.3);
    border-radius:14px;padding:16px;
    display:flex;align-items:flex-start;gap:12px;
}
.security-icon{font-size:24px;flex-shrink:0}
.security-text{
    color:rgba(255,255,255,.85);font-size:13px;line-height:1.7;
}
.security-text strong{color:#FCD34D}

/* Right Panel */
.right-panel{
    background:white;display:flex;
    align-items:center;justify-content:center;
    padding:60px 48px;
}
.form-box{width:100%;max-width:400px}

/* Steps visual */
.steps-visual{
    display:flex;align-items:center;
    justify-content:center;gap:0;margin-bottom:36px;
}
.step-v{
    display:flex;flex-direction:column;align-items:center;gap:6px;
}
.step-v-circle{
    width:40px;height:40px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:16px;font-weight:700;font-family:'Syne',sans-serif;
}
.step-v-circle.active{
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white;box-shadow:0 4px 12px rgba(22,163,74,.3);
}
.step-v-circle.inactive{
    background:#F0FDF4;color:#86EFAC;
    border:2px solid #DCFCE7;font-size:14px;
}
.step-v-label{font-size:10px;font-weight:600;letter-spacing:.5px;white-space:nowrap}
.step-v-label.active{color:#166534}
.step-v-label.inactive{color:#94A3B8}
.step-line{
    width:50px;height:2px;
    background:#DCFCE7;margin:0;
    margin-bottom:22px;
}

/* Form */
.form-icon-wrap{
    width:72px;height:72px;margin:0 auto 24px;
    background:linear-gradient(135deg,#F0FDF4,#DCFCE7);
    border:2px solid #BBF7D0;border-radius:20px;
    display:flex;align-items:center;justify-content:center;
    font-size:36px;
}
.form-title{
    font-family:'Syne',sans-serif;font-size:24px;
    font-weight:800;color:#166534;margin-bottom:8px;
    text-align:center;
}
.form-subtitle{
    font-size:14px;color:#64748B;line-height:1.7;
    text-align:center;margin-bottom:32px;
}
.form-subtitle strong{color:#166534}

.form-group{margin-bottom:20px}
.form-label{
    display:block;font-size:13px;font-weight:600;
    color:#374151;margin-bottom:7px;
}
.form-label span{color:#DC2626}
.input-wrap{position:relative}
.input-icon{
    position:absolute;left:14px;top:50%;
    transform:translateY(-50%);
    color:#9CA3AF;font-size:16px;pointer-events:none;
}
.form-input{
    width:100%;padding:13px 14px 13px 44px;
    border:1.5px solid #E5E7EB;border-radius:12px;
    font-size:14px;font-family:'DM Sans',sans-serif;
    color:#111827;outline:none;transition:all .2s;background:white;
}
.form-input:focus{
    border-color:#16A34A;
    box-shadow:0 0 0 3px rgba(22,163,74,.1);
}
.form-input::placeholder{color:#9CA3AF}

/* Info box */
.info-box{
    background:#F0FDF4;border:1px solid #DCFCE7;
    border-radius:12px;padding:14px 16px;
    display:flex;align-items:flex-start;gap:10px;
    margin-bottom:24px;
}
.info-box-icon{font-size:18px;flex-shrink:0}
.info-box-text{font-size:13px;color:#166534;line-height:1.7}

/* Submit Button */
.btn-submit{
    width:100%;padding:14px;
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white;font-size:15px;font-weight:700;
    border:none;border-radius:12px;cursor:pointer;
    transition:all .2s;
    box-shadow:0 4px 20px rgba(22,163,74,.3);
    font-family:'DM Sans',sans-serif;
    display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-submit:hover{
    background:linear-gradient(135deg,#14532D,#15803D);
    transform:translateY(-1px);
    box-shadow:0 6px 24px rgba(22,163,74,.4);
}
.btn-submit:active{transform:translateY(0)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}

/* Back to login */
.back-login{
    display:flex;align-items:center;justify-content:center;
    gap:8px;margin-top:20px;
}
.back-login a{
    display:flex;align-items:center;gap:6px;
    color:#166534;font-size:14px;font-weight:600;
    text-decoration:none;padding:10px 20px;
    border:1.5px solid #DCFCE7;border-radius:10px;
    transition:all .2s;
}
.back-login a:hover{background:#F0FDF4;border-color:#86EFAC}

/* Success State */
.success-box{
    text-align:center;padding:32px 24px;
}
.success-icon{
    width:80px;height:80px;margin:0 auto 20px;
    background:linear-gradient(135deg,#DCFCE7,#BBF7D0);
    border:2px solid #86EFAC;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:40px;animation:bounceIn .6s ease;
}
@keyframes bounceIn{
    0%{transform:scale(.5);opacity:0}
    70%{transform:scale(1.1)}
    100%{transform:scale(1);opacity:1}
}
.success-title{
    font-family:'Syne',sans-serif;font-size:22px;
    font-weight:800;color:#166534;margin-bottom:10px;
}
.success-desc{font-size:14px;color:#64748B;line-height:1.8;margin-bottom:28px}
.success-email{
    background:#F0FDF4;border:1px solid #DCFCE7;
    border-radius:10px;padding:12px;
    font-size:15px;font-weight:700;color:#166534;
    text-align:center;margin-bottom:20px;
}
.resend-text{font-size:13px;color:#64748B;text-align:center}
.resend-link{color:#166534;font-weight:600;text-decoration:none;cursor:pointer}
.resend-link:hover{text-decoration:underline}

/* Error */
.error-msg{
    background:#FEF2F2;border:1px solid #FECACA;
    border-radius:10px;padding:12px 14px;margin-bottom:16px;
}
.error-msg p{font-size:13px;color:#DC2626}

@media(max-width:900px){
    .main-wrap{grid-template-columns:1fr}
    .left-panel{display:none}
    .right-panel{padding:40px 24px;min-height:calc(100vh - 110px)}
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
    <div style="display:flex;align-items:center;gap:20px">
        <div class="top-bar-item"><span>📷</span> poroz.official</div>
        <div class="top-bar-item"><span>📱</span> 6281288334547</div>
    </div>
</div>

{{-- Navbar --}}
<div class="navbar">
    <a href="{{ route('home') }}" style="text-decoration:none">
        @if(file_exists(public_path('images/poroz-logo.png')))
            <img src="{{ asset('images/poroz-logo.png') }}"
                 alt="Poroz Institut" style="height:42px;width:auto">
        @else
        <div class="logo-text">
            <span><span class="poroz">PORO</span><span class="z">Z</span></span>
            <span class="tagline">Perkumpulan Organisasi Pengelola Zakat</span>
        </div>
        @endif
    </a>
    <a href="{{ route('login') }}" class="nav-back">← Kembali ke Login</a>
</div>

{{-- Main --}}
<div class="main-wrap">

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="ornament">☪</div>
        <div class="left-content">
            <div class="left-badge"><span>🔐</span> Reset Password</div>
            <h1 class="left-title">
                Jangan Khawatir,<br>
                Kami Bantu<br>
                <em>Pulihkan Akun</em>
            </h1>
            <p class="left-desc">
                Ikuti langkah mudah untuk mereset password kamu.
                Link reset akan dikirimkan ke email yang terdaftar.
            </p>

            {{-- Tips --}}
            <div class="tips-box">
                <div class="tips-title">💡 Cara Reset Password:</div>
                @foreach([
                    'Masukkan alamat email yang terdaftar di Poroz Institut',
                    'Cek kotak masuk email kamu (termasuk folder spam)',
                    'Klik link reset password dalam email',
                    'Buat password baru yang kuat dan mudah diingat',
                    'Login kembali dengan password baru',
                ] as $tip)
                <div class="tip-item">
                    <div class="tip-dot"></div>
                    <div class="tip-text">{{ $tip }}</div>
                </div>
                @endforeach
            </div>

            {{-- Security --}}
            <div class="security-box">
                <div class="security-icon">🛡️</div>
                <div class="security-text">
                    <strong>Keamanan Akun:</strong><br>
                    Link reset password hanya berlaku selama
                    <strong>60 menit</strong> dan hanya bisa digunakan
                    <strong>1 kali</strong>. Jangan bagikan ke siapapun.
                </div>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="form-box">

            {{-- Steps Visual --}}
            <div class="steps-visual">
                @foreach([
                    ['1','✉ Email','active'],
                    ['line','',''],
                    ['2','📧 Cek Email','inactive'],
                    ['line','',''],
                    ['3','🔑 Reset','inactive'],
                ] as [$type,$label,$status])
                    @if($type === 'line')
                        <div class="step-line"></div>
                    @else
                        <div class="step-v">
                            <div class="step-v-circle {{ $status }}">{{ $type }}</div>
                            <div class="step-v-label {{ $status }}">{{ $label }}</div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Success State (tampil setelah submit) --}}
            @if(session('status'))
            <div class="success-box">
                <div class="success-icon">✉️</div>
                <div class="success-title">Email Terkirim!</div>
                <div class="success-desc">
                    Link reset password sudah dikirimkan ke email kamu.
                    Silakan cek kotak masuk atau folder spam.
                </div>
                <div class="success-email">{{ session('email') ?? request('email') }}</div>
                <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:12px;
                            padding:14px;margin-bottom:20px;text-align:left">
                    <p style="font-size:13px;color:#92400E;line-height:1.7">
                        ⚠️ <strong>Tidak menerima email?</strong><br>
                        • Cek folder <strong>Spam / Junk</strong><br>
                        • Pastikan email yang dimasukkan benar<br>
                        • Tunggu beberapa menit lalu coba lagi
                    </p>
                </div>
                <div class="resend-text">
                    Belum terima?
                    <span class="resend-link" onclick="document.getElementById('resendForm').submit()">
                        Kirim ulang email
                    </span>
                </div>
                <form id="resendForm" method="POST" action="{{ route('password.email') }}" style="display:none">
                    @csrf
                    <input type="hidden" name="email" value="{{ request('email') }}">
                </form>
                <div class="back-login" style="margin-top:20px">
                    <a href="{{ route('login') }}">← Kembali ke Login</a>
                </div>
            </div>

            {{-- Form State --}}
            @else

            {{-- Icon --}}
            <div class="form-icon-wrap">🔐</div>
            <h1 class="form-title">Lupa Password?</h1>
            <p class="form-subtitle">
                Masukkan email yang terdaftar dan kami akan mengirimkan
                <strong>link reset password</strong> ke email kamu.
            </p>

            {{-- Error --}}
            @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                <p>❌ {{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('password.email') }}" id="resetForm">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        Alamat Email <span>*</span>
                    </label>
                    <div class="input-wrap">
                        <span class="input-icon">✉</span>
                        <input type="email" name="email" class="form-input"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required autofocus>
                    </div>
                    @error('email')
                    <p style="color:#DC2626;font-size:12px;margin-top:5px">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info --}}
                <div class="info-box">
                    <div class="info-box-icon">💡</div>
                    <div class="info-box-text">
                        Masukkan alamat email yang kamu gunakan saat mendaftar.
                        Link reset akan berlaku selama <strong>60 menit</strong>.
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" id="submitBtn"
                        onclick="handleSubmit()">
                    <span>📧</span>
                    <span id="btnText">Kirim Link Reset Password</span>
                </button>
            </form>

            {{-- Back to Login --}}
            <div class="back-login">
                <a href="{{ route('login') }}">← Kembali ke Login</a>
                <a href="{{ route('register') }}">Daftar Baru →</a>
            </div>

            @endif

        </div>
    </div>

</div>

<script>
document.getElementById('resetForm').addEventListener('submit', function(e) {
    const email = document.querySelector('input[name="email"]').value;

    // Validasi email tidak kosong
    if (!email) {
        e.preventDefault();
        return;
    }

    const btn     = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');

    // ✅ Ubah tampilan SETELAH form submit (tidak block submit)
    setTimeout(() => {
        btn.disabled          = true;
        btn.style.opacity     = '.8';
        btnText.textContent   = 'Mengirim...';
        btn.style.cursor      = 'not-allowed';
    }, 100);

    // Biarkan form submit berjalan normal
});
</script>

</body>
</html>