{{-- resources/views/layouts/navigation.blade.php --}}
{{-- Tema Hijau Islami — sesuai halaman login & register --}}

{{-- ══ TOP BAR ══════════════════════════════════════════ --}}
{{-- ══ TOP BAR ══ --}}
<div class="top-bar-nav" style="
    background: linear-gradient(90deg, #166534, #15803D);
    padding: 8px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    font-family: 'DM Sans', sans-serif;

    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 999;
">
    <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500">
            <span>✉</span> porozsmo@gmail.com
        </div>
        <div style="display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500">
            <span>📍</span> Perkumpulan Organisasi Pengelola Zakat
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:20px">
        <div style="display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500">
            <span>📷</span> poroz.official
        </div>
        <div style="display:flex;align-items:center;gap:7px;color:rgba(255,255,255,.9);font-size:12.5px;font-weight:500">
            <span>📱</span> 6281288334547
        </div>
    </div>
</div>

<div class="mt-10"></div>

{{-- ══ MAIN NAVBAR ═════════════════════════════════════ --}}
<nav id="mainNav" style="
    background: white;
    border-bottom: 2px solid #DCFCE7;
    height: 68px;
    display: flex;
    align-items: center;
    position: sticky;
    top: 30px;
    z-index: 1000;
    transition: all 0.3s ease;
    font-family: 'DM Sans', sans-serif;
">
    <div style="
        max-width: 1280px;
        width: 100%;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    ">
        {{-- LOGO --}}
        {{-- LOGO --}}
<a href="{{ route('home') }}"
   style="text-decoration:none;display:flex;align-items:center;gap:12px;flex-shrink:0">

    {{-- Logo --}}
    @if(file_exists(storage_path('app/public/poroz.png')))
        <img src="{{ asset('storage/poroz.png') }}"
             alt="Poroz Institut"
             style="height:44px;width:auto;object-fit:contain">
    @endif

    {{-- Text --}}
    <div style="display:flex;flex-direction:column;line-height:1">
        <div style="font-family:'Syne',sans-serif;font-size:24px;font-weight:900;
                    display:flex;align-items:baseline;gap:0">
            <span style="color:#166534;letter-spacing:-0.5px">PORO</span>
            <span style="color:#D97706;letter-spacing:-0.5px">Z</span>
        </div>

        <span style="font-size:9px;font-weight:600;color:#64748B;
                     letter-spacing:2.5px;text-transform:uppercase;
                     margin-top:-2px">
            Institut
        </span>
    </div>
</a>

        {{-- MENU DESKTOP --}}
        <div class="nav-menu-desktop" style="
            display:flex;align-items:center;gap:32px;
        ">
            @php
                $navLinks = [
                    ['route'=>'home',           'label'=>'Beranda'],
                    ['route'=>'courses.index',   'label'=>'Pelatihan'],
                    ['route'=>'about',           'label'=>'Tentang'],
                    ['route'=>'contact',           'label'=>'Kontak'],

                ];
            @endphp
            @foreach($navLinks as $link)
            <a href="{{ route($link['route']) }}" style="
                font-size: 14px;
                font-weight: {{ request()->routeIs($link['route']) ? '700' : '500' }};
                color: {{ request()->routeIs($link['route']) ? '#166534' : '#475569' }};
                text-decoration: none;
                position: relative;
                padding-bottom: 4px;
                transition: color .2s;
            "
            onmouseover="this.style.color='#166534'"
            onmouseout="this.style.color='{{ request()->routeIs($link['route']) ? '#166534' : '#475569' }}'">
                {{ $link['label'] }}
                @if(request()->routeIs($link['route']))
                <span style="
                    position:absolute;bottom:0;left:0;right:0;
                    height:2px;background:#166534;border-radius:2px;
                "></span>
                @endif
            </a>
            @endforeach
        </div>

        {{-- TOMBOL KANAN --}}
        <div class="nav-actions-desktop" style="display:flex;align-items:center;gap:10px">
            @auth
                {{-- Dropdown User --}}
                <div style="position:relative" id="userDropdownWrap">
                    <button onclick="toggleUserDropdown()" style="
                        display:flex;align-items:center;gap:10px;
                        background:none;border:1.5px solid #DCFCE7;
                        padding:8px 14px;border-radius:10px;cursor:pointer;
                        font-family:'DM Sans',sans-serif;font-size:14px;
                        font-weight:500;color:#374151;transition:all .2s;
                    "
                    onmouseover="this.style.borderColor='#86EFAC';this.style.background='#F0FDF4'"
                    onmouseout="this.style.borderColor='#DCFCE7';this.style.background='none'">
                        {{-- Avatar --}}
                        <div style="
                            width:30px;height:30px;border-radius:50%;
                            background:linear-gradient(135deg,#166534,#16A34A);
                            color:white;font-weight:700;font-size:13px;
                            display:flex;align-items:center;justify-content:center;
                            flex-shrink:0;
                        ">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            {{ explode(' ', auth()->user()->name)[0] }}
                        </span>
                        <svg style="width:14px;height:14px;color:#9CA3AF;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div id="userDropdown" style="
                        display:none;position:absolute;top:calc(100% + 8px);right:0;
                        background:white;border:1.5px solid #DCFCE7;border-radius:14px;
                        box-shadow:0 8px 32px rgba(22,101,52,.12);
                        min-width:200px;padding:8px;z-index:100;
                        font-family:'DM Sans',sans-serif;
                    ">
                        {{-- Info User --}}
                        <div style="padding:10px 12px;border-bottom:1px solid #F0FDF4;margin-bottom:4px">
                            <div style="font-weight:700;font-size:14px;color:#166534">
                                {{ auth()->user()->name }}
                            </div>
                            <div style="font-size:12px;color:#64748B">{{ auth()->user()->email }}</div>
                            <span style="
                                display:inline-block;margin-top:4px;
                                background:{{ auth()->user()->isAdmin() ? '#FEF9EC' : '#F0FDF4' }};
                                color:{{ auth()->user()->isAdmin() ? '#D97706' : '#166534' }};
                                font-size:11px;font-weight:700;padding:2px 8px;border-radius:50px;
                            ">
                                {{ auth()->user()->isAdmin() ? '🔑 Administrator' : '🎓 Peserta' }}
                            </span>
                        </div>

                        @if(auth()->user()->isAdmin())
                            @foreach([
                                ['href'=>route('admin.dashboard'),       'icon'=>'📊', 'label'=>'Admin Dashboard'],
                                ['href'=>route('admin.courses.index'),   'icon'=>'📚', 'label'=>'Kelola Pelatihan'],
                                ['href'=>route('admin.payments.index'),  'icon'=>'💰', 'label'=>'Pembayaran'],
                                ['href'=>route('admin.certificates.index'),'icon'=>'🏆','label'=>'Sertifikat'],
                            ] as $item)
                            <a href="{{ $item['href'] }}" style="
                                display:flex;align-items:center;gap:10px;
                                padding:9px 12px;border-radius:10px;
                                font-size:13.5px;font-weight:500;color:#374151;
                                text-decoration:none;transition:all .2s;
                            "
                            onmouseover="this.style.background='#F0FDF4';this.style.color='#166534'"
                            onmouseout="this.style.background='none';this.style.color='#374151'">
                                {{ $item['icon'] }} {{ $item['label'] }}
                            </a>
                            @endforeach
                        @else
                            @foreach([
                                ['href'=>route('dashboard'),          'icon'=>'🏠', 'label'=>'Dashboard'],
                                ['href'=>route('dashboard').'?tab=my-courses', 'icon'=>'📚', 'label'=>'Kursus Saya'],
                                ['href'=>route('dashboard').'?tab=certificates','icon'=>'🏆','label'=>'Sertifikat'],
                                ['href'=>route('dashboard').'?tab=transactions','icon'=>'💳','label'=>'Transaksi'],
                                ['href'=>route('dashboard').'?tab=profile','icon'=>'👤','label'=>'Edit Profil'],
                            ] as $item)
                            <a href="{{ $item['href'] }}" style="
                                display:flex;align-items:center;gap:10px;
                                padding:9px 12px;border-radius:10px;
                                font-size:13.5px;font-weight:500;color:#374151;
                                text-decoration:none;transition:all .2s;
                            "
                            onmouseover="this.style.background='#F0FDF4';this.style.color='#166534'"
                            onmouseout="this.style.background='none';this.style.color='#374151'">
                                {{ $item['icon'] }} {{ $item['label'] }}
                            </a>
                            @endforeach
                        @endif

                        {{-- Divider + Logout --}}
                        <div style="border-top:1px solid #F0FDF4;margin-top:4px;padding-top:4px">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" style="
                                    width:100%;text-align:left;
                                    display:flex;align-items:center;gap:10px;
                                    padding:9px 12px;border-radius:10px;
                                    font-size:13.5px;font-weight:500;color:#DC2626;
                                    background:none;border:none;cursor:pointer;
                                    font-family:'DM Sans',sans-serif;transition:all .2s;
                                "
                                onmouseover="this.style.background='#FEF2F2'"
                                onmouseout="this.style.background='none'">
                                    🚪 Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @else
                {{-- Belum login --}}
                <a href="{{ route('login') }}" style="
                    border: 1.5px solid #DCFCE7;
                    color: #166534;
                    padding: 8px 18px;
                    border-radius: 10px;
                    font-size: 14px;
                    font-weight: 600;
                    text-decoration: none;
                    transition: all .2s;
                    font-family: 'DM Sans', sans-serif;
                "
                onmouseover="this.style.background='#F0FDF4';this.style.borderColor='#86EFAC'"
                onmouseout="this.style.background='none';this.style.borderColor='#DCFCE7'">
                    Masuk
                </a>
                <a href="{{ route('register') }}" style="
                    background: linear-gradient(135deg, #166534, #16A34A);
                    color: white;
                    padding: 9px 20px;
                    border-radius: 10px;
                    font-size: 14px;
                    font-weight: 700;
                    text-decoration: none;
                    transition: all .2s;
                    box-shadow: 0 4px 15px rgba(22,163,74,.3);
                    font-family: 'DM Sans', sans-serif;
                "
                onmouseover="this.style.background='linear-gradient(135deg,#14532D,#15803D)';this.style.transform='translateY(-1px)'"
                onmouseout="this.style.background='linear-gradient(135deg,#166534,#16A34A)';this.style.transform='translateY(0)'">
                    Daftar Gratis
                </a>
            @endauth
        </div>

        {{-- HAMBURGER MOBILE --}}
        <button id="hamburgerBtn" onclick="toggleMobileMenu()" style="
            display:none;flex-direction:column;gap:5px;
            background:none;border:none;cursor:pointer;padding:8px;
            border-radius:8px;transition:background .2s;
        "
        onmouseover="this.style.background='#F0FDF4'"
        onmouseout="this.style.background='none'">
            <span id="hLine1" style="display:block;width:22px;height:2.5px;background:#374151;border-radius:2px;transition:all .3s"></span>
            <span id="hLine2" style="display:block;width:22px;height:2.5px;background:#374151;border-radius:2px;transition:all .3s"></span>
            <span id="hLine3" style="display:block;width:22px;height:2.5px;background:#374151;border-radius:2px;transition:all .3s"></span>
        </button>
    </div>
</nav>

{{-- MOBILE MENU --}}
<div id="mobileMenu" style="
    display:none;
    background:white;
    border-bottom:2px solid #DCFCE7;
    box-shadow:0 8px 24px rgba(22,101,52,.08);
    font-family:'DM Sans',sans-serif;
    position:sticky;
    top:68px;
    z-index:999;
">
    <div style="padding:16px 20px">
        {{-- Nav Links --}}
        <div style="display:flex;flex-direction:column;gap:2px;margin-bottom:16px">
            @foreach([
                [route('home'),         'Beranda'],
                [route('courses.index'),'Pelatihan'],
                ['#',                   'Tentang'],
                ['#',                   'Kontak'],
            ] as [$href, $label])
            <a href="{{ $href }}" style="
                display:block;padding:10px 14px;border-radius:10px;
                font-size:14px;font-weight:500;color:#374151;
                text-decoration:none;transition:all .2s;
            "
            onmouseover="this.style.background='#F0FDF4';this.style.color='#166534'"
            onmouseout="this.style.background='none';this.style.color='#374151'">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <div style="border-top:1px solid #F0FDF4;padding-top:16px">
            @auth
                <div style="display:flex;align-items:center;gap:12px;padding:12px;
                            background:#F0FDF4;border-radius:12px;margin-bottom:12px">
                    <div style="
                        width:40px;height:40px;border-radius:50%;flex-shrink:0;
                        background:linear-gradient(135deg,#166534,#16A34A);
                        color:white;font-weight:700;font-size:16px;
                        display:flex;align-items:center;justify-content:center;
                    ">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#166534">
                            {{ auth()->user()->name }}
                        </div>
                        <div style="font-size:12px;color:#64748B">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" style="
                    display:block;width:100%;text-align:center;
                    background:linear-gradient(135deg,#D97706,#B45309);
                    color:white;padding:12px;border-radius:12px;
                    font-size:14px;font-weight:700;text-decoration:none;margin-bottom:8px;
                ">
                    📊 Admin Dashboard
                </a>
                @else
                <a href="{{ route('dashboard') }}" style="
                    display:block;width:100%;text-align:center;
                    background:linear-gradient(135deg,#166534,#16A34A);
                    color:white;padding:12px;border-radius:12px;
                    font-size:14px;font-weight:700;text-decoration:none;margin-bottom:8px;
                ">
                    🏠 Dashboard
                </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="
                        width:100%;padding:12px;
                        border:1.5px solid #FECACA;background:#FEF2F2;
                        color:#DC2626;font-size:14px;font-weight:600;
                        border-radius:12px;cursor:pointer;
                        font-family:'DM Sans',sans-serif;
                    ">
                        🚪 Keluar
                    </button>
                </form>
            @else
                <div style="display:flex;flex-direction:column;gap:8px">
                    <a href="{{ route('login') }}" style="
                        display:block;text-align:center;
                        border:1.5px solid #DCFCE7;color:#166534;
                        padding:12px;border-radius:12px;
                        font-size:14px;font-weight:600;text-decoration:none;
                    ">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" style="
                        display:block;text-align:center;
                        background:linear-gradient(135deg,#166534,#16A34A);
                        color:white;padding:12px;border-radius:12px;
                        font-size:14px;font-weight:700;text-decoration:none;
                        box-shadow:0 4px 15px rgba(22,163,74,.3);
                    ">
                        Daftar Gratis
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>

{{-- ══ GLOBAL CSS OVERRIDE ══════════════════════════════ --}}
<style>
:root {
    --primary:        #16A34A;
    --primary-dark:   #15803D;
    --primary-darker: #166534;
    --primary-light:  #DCFCE7;
    --primary-bg:     #F0FDF4;
    --accent:         #D97706;
    --accent-light:   #FEF3C7;
    --accent-dark:    #B45309;
    --gold:           #F59E0B;
    --navy:           #052E16;
}

/* ── HERO ── */
.hero, section.hero {
    background: linear-gradient(135deg, #052E16 0%, #166534 40%, #15803D 70%, #16A34A 100%) !important;
}
.hero h1 em { color: #86EFAC !important; }
.hero-badge { background: rgba(255,255,255,.12) !important; border-color: rgba(255,255,255,.2) !important; }
.hero-badge::before { color: #F59E0B !important; }
.hero-stat .num { color: white !important; }
.hero-card-icon { background: var(--primary) !important; }
.progress-fill { background: linear-gradient(90deg, var(--primary), #4ADE80) !important; }
.btn-hero-primary { color: var(--primary-darker) !important; }

/* ── BUTTONS ── */
.btn-primary {
    background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important;
    box-shadow: 0 4px 15px rgba(22,163,74,.3) !important;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #14532D, var(--primary-dark)) !important;
    box-shadow: 0 6px 20px rgba(22,163,74,.4) !important;
}
.btn-ghost { border-color: var(--primary-light) !important; color: var(--primary-darker) !important; }
.btn-ghost:hover { border-color: #86EFAC !important; background: var(--primary-bg) !important; }

/* ── SECTION LABELS ── */
.section-label {
    background: var(--primary-bg) !important;
    color: var(--primary-darker) !important;
    border-color: var(--primary-light) !important;
}
.section-title { color: var(--navy) !important; }

/* ── COURSE CARDS ── */
.course-card:hover { border-color: var(--primary-light) !important; box-shadow: 0 12px 40px rgba(22,163,74,.1) !important; }
.course-cat   { color: var(--primary-darker) !important; }
.course-price { color: var(--primary-darker) !important; }
.course-badge { background: var(--accent) !important; }
.stars        { color: var(--gold) !important; }
.course-thumb    { background: linear-gradient(135deg, var(--primary-darker), var(--navy)) !important; }
.course-thumb.t4 { background: linear-gradient(135deg, var(--accent), var(--accent-dark)) !important; }

/* ── FEATURES ── */
.feature-card        { background: var(--primary-bg) !important; border-color: var(--primary-light) !important; }
.feature-card:hover  { background: var(--primary-light) !important; border-color: #86EFAC !important; }
.feature-icon        { background: var(--primary-darker) !important; }

/* ── TESTIMONIALS ── */
.testi-stars { color: var(--gold) !important; }
.testi-av    { background: var(--primary) !important; }
.testi-av.g2 { background: var(--accent-dark) !important; }
.testi-av.g3 { background: #059669 !important; }

/* ── CTA ── */
.cta-section { background: linear-gradient(135deg, var(--navy), var(--primary-darker)) !important; }

/* ── AUTH ── */
.form-input:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(22,163,74,.1) !important; }
.auth-switch a { color: var(--primary-darker) !important; }

/* ── SIDEBAR ── */
.sidebar-item.active { background: var(--primary-bg) !important; color: var(--primary-darker) !important; }
.sidebar-item:hover  { color: var(--primary) !important; }
.sidebar-role        { background: var(--primary-bg) !important; color: var(--primary) !important; }
.sidebar-av          { background: var(--primary-darker) !important; }
#adminSidebar .sidebar-av   { background: var(--accent) !important; }
#adminSidebar .sidebar-role { background: var(--accent-light) !important; color: var(--accent-dark) !important; }
#adminSidebar .sidebar-item.active { background: var(--accent-light) !important; color: var(--accent-dark) !important; }

/* ── PROGRESS ── */
.prog-fill { background: var(--primary) !important; }
.prog-pct  { color: var(--primary-darker) !important; }
.prog-bar  { background: var(--primary-bg) !important; }

/* ── BUTTONS SMALL ── */
.btn-sm.primary { background: var(--primary-darker) !important; }
.btn-sm.primary:hover { background: var(--primary-dark) !important; }
.btn-sm.outline { color: var(--primary-darker) !important; border-color: var(--primary-light) !important; }
.btn-sm.outline:hover { background: var(--primary-bg) !important; }

/* ── BADGES ── */
.badge-info    { background: var(--primary-bg) !important; color: var(--primary-darker) !important; }
.badge-success { background: #DCFCE7 !important; color: #166534 !important; }
.badge-warning { background: var(--accent-light) !important; color: var(--accent-dark) !important; }

/* ── UJIAN ── */
.timer { color: var(--primary-darker) !important; background: var(--primary-bg) !important; border-color: var(--primary-light) !important; }
.q-num { color: var(--primary-darker) !important; }
.q-option:hover      { border-color: #86EFAC !important; background: var(--primary-bg) !important; }
.q-option.selected   { border-color: var(--primary) !important; background: var(--primary-bg) !important; }
.q-option.selected .q-radio { border-color: var(--primary) !important; background: var(--primary) !important; }

/* ── SERTIFIKAT ── */
.certificate       { border-color: var(--primary-darker) !important; }
.cert-logo         { color: var(--primary-darker) !important; }
.cert-logo span    { background: var(--primary-darker) !important; }
.cert-name         { color: var(--primary-darker) !important; }
.cert-deco-star    { color: var(--gold) !important; }
.cert-course       { background: var(--primary-bg) !important; border-color: var(--primary-light) !important; color: var(--navy) !important; }
.cert-border-inner { border-color: var(--primary-light) !important; }
.cert-seal         { border-color: var(--primary-darker) !important; color: var(--primary-darker) !important; }

/* ── VIDEO PLAYER ── */
.vc-fill { background: var(--primary) !important; }
.ps-lesson.active { border-left-color: var(--primary-darker) !important; background: var(--primary-bg) !important; }
.ps-lesson.active .ps-num { background: var(--primary-darker) !important; }
.ps-lesson.done .ps-num   { background: var(--primary) !important; }

/* ── COURSE DETAIL ── */
.cd-price         { color: var(--primary-darker) !important; }
.cd-info .course-cat { color: #86EFAC !important; }
.cd-video-preview { background: linear-gradient(135deg, var(--primary-darker), var(--navy)) !important; }
.play-btn         { color: var(--primary-darker) !important; }
.cd-include-item::before { color: #4ADE80 !important; }

/* ── PAYMENT ── */
.bank-option:hover, .bank-option.selected { border-color: var(--primary) !important; background: var(--primary-bg) !important; }
.upload-area:hover { border-color: #4ADE80 !important; background: var(--primary-bg) !important; }

/* ── CHATBOT ── */
#chatbot-toggle    { background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important; box-shadow: 0 8px 32px rgba(22,101,52,.3) !important; }
#chatbot-header    { background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important; }
.msg-bot-avatar    { background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important; }
.msg-user-bubble   { background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important; }
.qr-btn            { border-color: var(--primary-light) !important; color: var(--primary-darker) !important; }
.qr-btn:hover      { background: var(--primary-bg) !important; border-color: var(--primary) !important; }
#chatbot-send      { background: linear-gradient(135deg, var(--primary-darker), var(--primary)) !important; }
#chatbot-badge     { background: var(--accent) !important; }
.input-wrapper:focus-within { border-color: var(--primary) !important; }

/* ── TABLE HEADER ── */
thead th { background: var(--primary-bg) !important; color: var(--primary-darker) !important; }

/* ── TABS ── */
.tab.active { color: var(--primary-darker) !important; }

/* ── ENROLLED ── */
.enrolled-item:hover { border-color: var(--primary-light) !important; background: var(--primary-bg) !important; }

/* ── FOOTER ── */
footer { background: var(--navy) !important; }

/* ── SCROLLBAR ── */
::-webkit-scrollbar-thumb { background: var(--primary-light); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: var(--primary); }

/* ── FOCUS ── */
*:focus-visible { outline: 2px solid var(--primary) !important; outline-offset: 2px; }
input[type="checkbox"], input[type="radio"] { accent-color: var(--primary) !important; }

/* ── STAT ICON ── */
.stat-icon.green  { background: var(--primary-bg) !important; }
.stat-icon.green { background: #DCFCE7 !important; }

/* ── RESPONSIVE HAMBURGER ── */
@media(max-width:900px) {
    .nav-menu-desktop   { display: none !important; }
    .nav-actions-desktop { display: none !important; }
    #hamburgerBtn       { display: flex !important; }
}
@media(min-width:901px) {
    #mobileMenu { display: none !important; }
}

/* ── NAVBAR SCROLL ── */
nav#mainNav.scrolled {
    box-shadow: 0 4px 20px rgba(22,101,52,.1) !important;
    border-bottom-color: #BBF7D0 !important;
}
</style>

<script>
// ── Dropdown User ──────────────────────────────────────
function toggleUserDropdown() {
    const dd = document.getElementById('userDropdown');
    if (dd) dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('userDropdownWrap');
    const dd   = document.getElementById('userDropdown');
    if (wrap && dd && !wrap.contains(e.target)) {
        dd.style.display = 'none';
    }
});

// ── Mobile Menu ────────────────────────────────────────
let mobileOpen = false;
function toggleMobileMenu() {
    mobileOpen = !mobileOpen;
    const menu = document.getElementById('mobileMenu');
    const l1   = document.getElementById('hLine1');
    const l2   = document.getElementById('hLine2');
    const l3   = document.getElementById('hLine3');
    if (menu) menu.style.display = mobileOpen ? 'block' : 'none';
    if (l1 && l2 && l3) {
        if (mobileOpen) {
            l1.style.transform = 'rotate(45deg) translate(5px, 5px)';
            l2.style.opacity   = '0';
            l3.style.transform = 'rotate(-45deg) translate(5px, -5px)';
        } else {
            l1.style.transform = 'none';
            l2.style.opacity   = '1';
            l3.style.transform = 'none';
        }
    }
}

// ── Navbar Scroll Effect ───────────────────────────────
window.addEventListener('scroll', function() {
    const nav = document.getElementById('mainNav');
    if (!nav) return;
    if (window.scrollY > 10) {
        nav.classList.add('scrolled');
        nav.style.boxShadow    = '0 4px 20px rgba(22,101,52,.1)';
        nav.style.borderBottom = '2px solid #BBF7D0';
    } else {
        nav.classList.remove('scrolled');
        nav.style.boxShadow    = 'none';
        nav.style.borderBottom = '2px solid #DCFCE7';
    }
});
</script>