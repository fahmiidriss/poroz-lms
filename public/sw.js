// public/sw.js
const CACHE_NAME    = 'poroz-v1';
const OFFLINE_URL   = '/offline';

// File yang di-cache saat install
const STATIC_CACHE = [
    '/',
    '/courses',
    '/tentang',
    '/kontak',
    '/offline',
    '/manifest.json',
    '/images/poroz-logo.png',
];

// ── Install ──────────────────────────────────────────────
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
              .then(cache => cache.addAll(STATIC_CACHE))
              .then(() => self.skipWaiting())
    );
});

// ── Activate ─────────────────────────────────────────────
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys.filter(k => k !== CACHE_NAME)
                    .map(k => caches.delete(k))
            )
        ).then(() => self.clients.claim())
    );
});

// ── Fetch (Cache First untuk aset, Network First untuk halaman) ──
self.addEventListener('fetch', event => {
    const url = new URL(event.request.url);

    // Skip request non-GET & admin
    if (event.request.method !== 'GET') return;
    if (url.pathname.startsWith('/admin')) return;

    // Cache First untuk aset statis (css, js, gambar)
    if (
        url.pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|webp|ico|woff|woff2)$/)
    ) {
        event.respondWith(
            caches.match(event.request)
                  .then(cached => cached || fetch(event.request)
                      .then(response => {
                          const clone = response.clone();
                          caches.open(CACHE_NAME)
                                .then(cache => cache.put(event.request, clone));
                          return response;
                      })
                  )
        );
        return;
    }

    // Network First untuk halaman HTML
    event.respondWith(
        fetch(event.request)
            .then(response => {
                // Cache halaman yang berhasil diload
                if (response.ok) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME)
                          .then(cache => cache.put(event.request, clone));
                }
                return response;
            })
            .catch(() =>
                // Jika offline, coba dari cache
                caches.match(event.request)
                      .then(cached => cached || caches.match(OFFLINE_URL))
            )
    );
});