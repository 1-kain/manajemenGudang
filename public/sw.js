const CACHE_NAME = 'gudang-pwa-v1';

// Install Event
self.addEventListener('install', (event) => {
    self.skipWaiting();
});

// Activate Event
self.addEventListener('activate', (event) => {
    event.waitUntil(clients.claim());
});

// Fetch Event (Network First Strategy agar data stok selalu paling baru)
self.addEventListener('fetch', (event) => {
    // Abaikan request non-GET (seperti POST stok, PUT, DELETE) agar Laravel tidak error
    if (event.request.method !== 'GET') return;

    event.respondWith(
        fetch(event.request).catch(() => {
            return caches.match(event.request);
        })
    );
});