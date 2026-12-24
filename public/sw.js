const CACHE_NAME = 'softlocks-static-v1';

const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/pwa-icon.svg'
];

// Install the service worker.
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

// Activate and remove old caches.
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((name) => name.startsWith('softlocks-static-'))
                        .filter((name) => name !== CACHE_NAME)
                        .map((name) => caches.delete(name))
                );
            })
            .then(() => self.clients.claim())
    );
});

// Handle requests.
self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Never cache requests to external domains.
    if (url.origin !== self.location.origin) {
        return;
    }

    // Handle page navigation.
    if (request.mode === 'navigate') {

        const restrictedPaths = [
            '/admin',
            '/manager',
            '/customer/carts',
            '/checkout',
            '/buy-now',
            '/orders',
            '/login',
            '/logout'
        ];

        const isRestricted = restrictedPaths.some((path) => {
            return url.pathname === path ||
                url.pathname.startsWith(path + '/');
        });

        // Never provide offline fallbacks for protected or transactional pages.
        if (isRestricted) {
            return;
        }

        event.respondWith(
            fetch(request).catch(() => {
                return caches.match(OFFLINE_URL);
            })
        );

        return;
    }

    // Cache only compiled Vite assets and our PWA static files.
    const isStaticAsset =
        url.pathname.startsWith('/build/') ||
        url.pathname === '/pwa-icon.svg' ||
        url.pathname === '/manifest.webmanifest';

    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(request).then((cachedResponse) => {

            if (cachedResponse) {
                return cachedResponse;
            }

            return fetch(request).then((response) => {

                if (response && response.ok) {
                    const responseToCache = response.clone();

                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(request, responseToCache);
                    });
                }

                return response;
            });
        })
    );
});