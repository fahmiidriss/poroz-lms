{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Title --}}
    <title>@yield('title', 'Poroz Institut') — Platform Pelatihan Online</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/poroz.png') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    {{-- Custom Style --}}
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    {{-- Additional Styles --}}
    @stack('styles')

     {{-- ✅ PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#166534">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Poroz Institut">
    <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/images/icons/icon-152x152.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Poroz Institut">
    {{-- ... link font, tailwind dll ... --}}

</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Navbar --}}
    @include('layouts.navigation')

    {{-- Flash Message --}}
    @if(session('success'))
        <div id="flash-success"
             class="fixed bottom-6 right-6 z-50 bg-green-600 text-white
                    px-5 py-3 rounded-xl shadow-lg text-sm font-medium
                    flex items-center gap-2 max-w-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div id="flash-error"
             class="fixed bottom-6 right-6 z-50 bg-red-600 text-white
                    px-5 py-3 rounded-xl shadow-lg text-sm font-medium
                    flex items-center gap-2 max-w-sm">
            ❌ {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div id="flash-info"
             class="fixed bottom-6 right-6 z-50 bg-green-600 text-white
                    px-5 py-3 rounded-xl shadow-lg text-sm font-medium
                    flex items-center gap-2 max-w-sm">
            ℹ️ {{ session('info') }}
        </div>
    @endif

    {{-- ✅ KONTEN UTAMA — menggunakan @yield bukan {{ $slot }} --}}
    <main class="pt-16">
        @yield('content')
    </main>

    {{-- Footer --}}
@hasSection('hide-footer')
@else
    <footer class="bg-emerald-900 text-emerald-100 py-12 mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-2xl bg-white text-emerald-900 flex items-center justify-center font-bold text-xl shadow-lg">
                            P
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold text-white">
                                POROZ Institut
                            </h2>
                            <p class="text-sm text-emerald-300">
                                Platform Pelatihan & Pengembangan SDM Zakat
                            </p>
                        </div>
                    </div>

                    <p class="text-sm leading-relaxed text-emerald-200">
                        POROZ Institut hadir sebagai wadah pembelajaran dan pengembangan
                        kompetensi bagi pengelola zakat yang profesional, amanah,
                        dan berdaya saing.
                    </p>
                </div>

                {{-- Navigasi --}}
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">
                        Navigasi
                    </h3>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-white transition">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('about') }}" class="hover:text-white transition">
                                Tentang Kami
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('courses.index') }}" class="hover:text-white transition">
                                Program Pelatihan
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('contact') }}" class="hover:text-white transition">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">
                        Kontak
                    </h3>

                    <ul class="space-y-3 text-sm text-emerald-200">
                        <li>Email: porozsmo@gmail.com</li>
                        <li>Telepon: +62 81288334547</li>
                        <li>Indonesia</li>
                    </ul>
                </div>
            </div>

            {{-- Bottom --}}
            <div class="border-t border-emerald-800 mt-10 pt-6 text-center">
                <p class="text-sm">
                    © {{ date('Y') }} POROZ Institut. All rights reserved.
                </p>

                </p>
            </div>
        </div>
    </footer>
@endif

    {{-- Script tambahan per halaman --}}
    @stack('scripts')

    {{-- Auto hide flash message setelah 4 detik --}}
    <script>
        ['flash-success', 'flash-error', 'flash-info'].forEach(id => {
            const el = document.getElementById(id);
            if (el) setTimeout(() => el.remove(), 4000);
        });
    </script>

@stack('scripts')

    @include('components.chatbot')

{{-- ✅ Register Service Worker --}}
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => console.log('SW registered:', reg.scope))
                .catch(err => console.log('SW error:', err));
        });
    }
    </script>

    {{-- ✅ GANTI banner lama dengan ini --}}
<div id="pwaInstallBanner" style="
    display: none;
    position: fixed;
    bottom: 90px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9998;
    background: white;
    border-radius: 16px;
    padding: 14px 20px;
    box-shadow: 0 8px 32px rgba(22,101,52,.25);
    border: 1.5px solid #DCFCE7;
    align-items: center;
    gap: 14px;
    max-width: 360px;
    width: calc(100% - 40px);
    font-family: 'DM Sans', sans-serif;
">
    <div style="width:44px;height:44px;border-radius:12px;flex-shrink:0;
        background:linear-gradient(135deg,#166534,#16A34A);
        display:flex;align-items:center;justify-content:center;font-size:22px">
        🕌
    </div>
    <div style="flex:1;min-width:0">
        <div style="font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:#052E16">
            Install Poroz Institut
        </div>
        <div style="font-size:12px;color:#64748B;margin-top:2px">
            Tambahkan ke layar utama HP kamu
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0">
        <button id="pwaInstallBtn" style="
            background:linear-gradient(135deg,#166534,#16A34A);
            color:white;border:none;padding:8px 14px;
            border-radius:8px;font-size:13px;font-weight:700;
            cursor:pointer;white-space:nowrap;
        ">Install</button>
        <button id="pwaDismissBtn" style="
            background:none;border:1.5px solid #DCFCE7;
            color:#64748B;padding:8px 10px;
            border-radius:8px;font-size:13px;cursor:pointer;
        ">✕</button>
    </div>
</div>

   <script>
// ══ PWA Install Banner ══════════════════════════════════
let deferredPrompt  = null;
const banner        = document.getElementById('pwaInstallBanner');
const installBtn    = document.getElementById('pwaInstallBtn');
const dismissBtn    = document.getElementById('pwaDismissBtn');

function showBanner() {
    if (!banner) return;
    // Jangan tampilkan jika sudah ditutup hari ini
    if (sessionStorage.getItem('pwaDismissed')) return;
    // Jangan tampilkan jika sudah terinstall
    if (window.matchMedia('(display-mode: standalone)').matches) return;

    banner.style.display = 'flex';
}

function hideBanner() {
    if (banner) banner.style.display = 'none';
}

// ── Tangkap event install dari browser ──────────────────
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    console.log('PWA: beforeinstallprompt fired ✅');

    // Tampilkan banner setelah 2 detik
    setTimeout(showBanner, 2000);
});

// ── Tombol Install ──────────────────────────────────────
if (installBtn) {
    installBtn.addEventListener('click', async () => {
        hideBanner();
        if (!deferredPrompt) return;

        // Tampilkan dialog install browser
        deferredPrompt.prompt();

        const { outcome } = await deferredPrompt.userChoice;
        console.log('PWA install outcome:', outcome);

        deferredPrompt = null;
    });
}

// ── Tombol Tutup ────────────────────────────────────────
if (dismissBtn) {
    dismissBtn.addEventListener('click', () => {
        hideBanner();
        sessionStorage.setItem('pwaDismissed', '1');
    });
}

// ── Deteksi sudah terinstall ────────────────────────────
window.addEventListener('appinstalled', () => {
    console.log('PWA: App installed! ✅');
    hideBanner();
    deferredPrompt = null;
});

// ── Register Service Worker ─────────────────────────────
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(reg => {
                console.log('SW registered ✅ Scope:', reg.scope);
            })
            .catch(err => {
                console.warn('SW registration failed:', err);
            });
    });
}
</script>

</body>

</body>
</html>