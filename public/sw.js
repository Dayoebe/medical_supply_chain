const CACHE_NAME = 'luminary-static-v1';
const STATIC_ASSETS = [
    '/offline.html',
    '/favicon.svg',
    '/site.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/maskable-192.png',
    '/icons/maskable-512.png',
    '/images/luminary-og.png',
    '/images/medical-supply-traceability-hero.png',
    '/images/regulator-dashboard-mockup.svg',
    '/images/pharmacy-scan-flow.svg',
    '/images/supply-chain-movement-map.svg',
];

const PRIVATE_PREFIXES = [
    '/dashboard',
    '/profile',
    '/super-admin',
    '/regulator',
    '/manufacturer',
    '/pharmacy',
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password',
    '/verify-email',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys
                .filter((key) => key !== CACHE_NAME)
                .map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    if (PRIVATE_PREFIXES.some((prefix) => url.pathname.startsWith(prefix))) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .catch(() => caches.match('/offline.html')),
        );

        return;
    }

    event.respondWith(
        caches.match(request)
            .then((cached) => cached || fetch(request).then((response) => {
                const responseClone = response.clone();

                if (response.ok) {
                    caches.open(CACHE_NAME).then((cache) => cache.put(request, responseClone));
                }

                return response;
            })),
    );
});
