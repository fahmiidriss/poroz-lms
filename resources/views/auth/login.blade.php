{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — Poroz Institut</title>
<!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<script src="https://cdn.tailwindcss.com"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#F0FDF4}

/* Top Bar */
.top-bar{
    background:linear-gradient(90deg,#166534,#15803D);
    padding:9px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:8px;
}
.top-bar-item{display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500}
.top-bar-right{display:flex;align-items:center;gap:20px}

/* Navbar */
.navbar{
    background:white;
    border-bottom:2px solid #DCFCE7;
    padding:12px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 2px 12px rgba(22,101,52,.07);
}
.logo-wrap{display:flex;align-items:center;gap:12px;text-decoration:none}
.logo-text{font-family:'Syne',sans-serif}
.logo-text .poroz{font-size:26px;font-weight:900;color:#166534;letter-spacing:-0.5px}
.logo-text .z{color:#D97706}
.logo-text .tagline{font-size:10px;color:#64748B;font-weight:500;letter-spacing:.5px;display:block;margin-top:-2px}
.nav-back{
    display:flex;align-items:center;gap:6px;
    color:#166534;font-size:14px;font-weight:600;
    text-decoration:none;
    border:1.5px solid #DCFCE7;
    padding:7px 14px;border-radius:8px;
    transition:all .2s;
}
.nav-back:hover{background:#F0FDF4;border-color:#86EFAC}

/* Main Layout */
.main-wrap{
    min-height:calc(100vh - 110px);
    display:grid;
    grid-template-columns:1fr 1fr;
}

/* Left Panel */
.left-panel{
    background:linear-gradient(160deg,#052E16 0%,#166534 50%,#15803D 100%);
    padding:60px 48px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
    overflow:hidden;
}
.left-panel::before{
    content:'';position:absolute;inset:0;
    background:url("data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='50' cy='50' r='40' fill='none' stroke='rgba(255,255,255,0.03)' stroke-width='1'/%3E%3Ccircle cx='50' cy='50' r='20' fill='none' stroke='rgba(255,255,255,0.03)' stroke-width='1'/%3E%3C/svg%3E");
    background-size:100px 100px;
}
.left-panel::after{
    content:'';position:absolute;
    bottom:-80px;right:-80px;
    width:300px;height:300px;
    border-radius:50%;
    background:rgba(255,255,255,.04);
}
.left-content{position:relative;z-index:1}
.left-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.9);
    padding:7px 16px;border-radius:50px;
    font-size:13px;font-weight:500;margin-bottom:28px;
}
.left-badge span{color:#FCD34D;font-size:14px}
.left-title{
    font-family:'Syne',sans-serif;
    font-size:clamp(28px,3.5vw,42px);
    font-weight:800;color:white;
    line-height:1.15;margin-bottom:20px;
}
.left-title em{font-style:normal;color:#86EFAC}
.left-desc{color:rgba(255,255,255,.75);font-size:15px;line-height:1.8;margin-bottom:36px}

/* Stats */
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:40px}
.stat-item{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:14px;padding:16px;text-align:center;
    backdrop-filter:blur(8px);
}
.stat-num{font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:white;display:block}
.stat-lbl{font-size:11px;color:rgba(255,255,255,.65);margin-top:4px}

/* Features list */
.features-list{display:flex;flex-direction:column;gap:12px}
.feature-item{display:flex;align-items:center;gap:12px}
.feature-icon{
    width:36px;height:36px;border-radius:10px;
    background:rgba(255,255,255,.12);
    display:flex;align-items:center;justify-content:center;
    font-size:17px;flex-shrink:0;
}
.feature-text{color:rgba(255,255,255,.85);font-size:14px;font-weight:500}

/* Right Panel - Form */
.right-panel{
    background:white;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:48px 40px;
}
.form-box{width:100%;max-width:420px}
.form-header{margin-bottom:32px}
.form-title{
    font-family:'Syne',sans-serif;
    font-size:26px;font-weight:800;color:#166534;
    margin-bottom:8px;
}
.form-subtitle{font-size:14px;color:#64748B;line-height:1.6}

/* Form Group */
.form-group{margin-bottom:18px}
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
    width:100%;
    padding:12px 14px 12px 42px;
    border:1.5px solid #E5E7EB;
    border-radius:12px;
    font-size:14px;font-family:'DM Sans',sans-serif;
    color:#111827;
    outline:none;
    transition:all .2s;
    background:white;
}
.form-input:focus{
    border-color:#16A34A;
    box-shadow:0 0 0 3px rgba(22,163,74,.1);
}
.form-input::placeholder{color:#9CA3AF}
.form-input.no-icon{padding-left:14px}

/* Password toggle */
.input-toggle{
    position:absolute;right:14px;top:50%;
    transform:translateY(-50%);
    background:none;border:none;cursor:pointer;
    color:#9CA3AF;font-size:16px;padding:4px;
}
.input-toggle:hover{color:#166534}

/* Forgot */
.forgot-row{
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:24px;
}
.check-label{
    display:flex;align-items:center;gap:8px;
    font-size:13px;color:#374151;cursor:pointer;
}
.check-label input{accent-color:#16A34A;width:15px;height:15px}
.forgot-link{font-size:13px;color:#16A34A;font-weight:600;text-decoration:none}
.forgot-link:hover{text-decoration:underline}

/* Submit Button */
.btn-submit{
    width:100%;padding:13px;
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

/* Divider */
.divider{
    display:flex;align-items:center;gap:12px;
    margin:20px 0;
}
.divider::before,.divider::after{
    content:'';flex:1;height:1px;background:#E5E7EB;
}
.divider span{font-size:12px;color:#9CA3AF;white-space:nowrap}

/* Switch */
.switch-text{
    text-align:center;font-size:14px;color:#64748B;margin-top:20px;
}
.switch-link{color:#166534;font-weight:700;text-decoration:none}
.switch-link:hover{text-decoration:underline}

/* Error */
.error-msg{
    background:#FEF2F2;border:1px solid #FECACA;
    border-radius:10px;padding:12px 14px;margin-bottom:16px;
}
.error-msg p{font-size:13px;color:#DC2626}

/* Demo Info */
.demo-box{
    background:#F0FDF4;border:1px solid #BBF7D0;
    border-radius:12px;padding:14px;margin-top:16px;
}
.demo-box p{font-size:12px;color:#166534;line-height:1.7}
.demo-box strong{font-weight:700}

/* Ornamen islamik */
.ornament{
    position:absolute;top:20px;right:20px;
    opacity:.15;font-size:80px;line-height:1;
    pointer-events:none;
}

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
        <div class="top-bar-item">
            <span>✉</span> porozsmo@gmail.com
        </div>
        <div class="top-bar-item">
            <span>📍</span> Perkumpulan Organisasi Pengelola Zakat
        </div>
    </div>
    <div class="top-bar-right">
        <div class="top-bar-item">
            <span>📷</span> poroz.official
        </div>
        <div class="top-bar-item">
            <span>📱</span> 6281288334547
        </div>
    </div>
</div>

{{-- Navbar --}}
<div class="navbar">
    <a href="{{ route('home') }}" class="logo-wrap">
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
    <a href="{{ route('home') }}" class="nav-back">
        ← Kembali ke Beranda
    </a>
</div>

{{-- Main --}}
<div class="main-wrap">

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="ornament">☪</div>
        <div class="left-content">
            <div class="left-badge">
                <span>✦</span> Platform Pelatihan Amil Online 
            </div>
            <h1 class="left-title">
                Selamat Datang di<br>
                <em>Poroz Institut</em>
            </h1>
            <p class="left-desc">
                Platform pelatihan online terpercaya yang mengintegrasikan nilai-nilai Islami
                dengan keterampilan profesional terkini.
            </p>

            {{-- Stats --}}
            <div class="stats-grid">
                @foreach([['50K+','Peserta'],['200+','Kursus'],['98%','Kepuasan']] as [$n,$l])
                <div class="stat-item">
                    <span class="stat-num">{{$n}}</span>
                    <div class="stat-lbl">{{$l}}</div>
                </div>
                @endforeach
            </div>

            {{-- Features --}}
            <div class="features-list">
                @foreach([
                    ['🎓','Sertifikat Resmi Terverifikasi'],
                    ['🎬','Video Streaming HD Berkualitas'],
                    ['📋','Ujian Online & Evaluasi Otomatis'],
                    ['🛡️','Garansi Uang Kembali 30 Hari'],
                ] as [$icon,$text])
                <div class="feature-item">
                    <div class="feature-icon">{{$icon}}</div>
                    <div class="feature-text">{{$text}}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Panel - Form Login --}}
    <div class="right-panel">
        <div class="form-box">

            {{-- Header --}}
            <div class="form-header">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,#166534,#16A34A);
                                border-radius:12px;display:flex;align-items:center;justify-content:center;
                                font-size:20px;box-shadow:0 4px 12px rgba(22,163,74,.3)">
                        🔑
                    </div>
                    <div>
                        <div style="font-size:11px;color:#D97706;font-weight:700;letter-spacing:1px;text-transform:uppercase">
                            Poroz Institut
                        </div>
                    </div>
                </div>
                <h1 class="form-title">Masuk ke Akun</h1>
                <p class="form-subtitle">
                    Lanjutkan perjalanan belajarmu bersama Poroz Institut
                </p>
            </div>

            {{-- Error --}}
            @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                <p>❌ {{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">Email <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">✉</span>
                        <input type="email" name="email" class="form-input"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label">Password <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" id="passwordInput"
                               class="form-input" placeholder="Masukkan password" required>
                        <button type="button" class="input-toggle"
                                onclick="togglePassword()">👁</button>
                    </div>
                </div>

                {{-- Remember & Forgot --}}
                <div class="forgot-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa password?
                    </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit">
                    <span>🚀</span> Masuk ke Akun
                </button>
            </form>

            <div class="divider"><span>atau</span></div>

            {{-- Switch to Register --}}
            <div class="switch-text">
                Belum punya akun?
                <a href="{{ route('register') }}" class="switch-link">Daftar Sekarang →</a>
            </div>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>