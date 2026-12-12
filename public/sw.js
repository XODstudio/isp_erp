const CACHE_NAME = 'isp-erp-v1';

self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(clients.claim());
});

self.addEventListener('fetch', (event) => {
    // Pass-through agar data Livewire & ERP selalu real-time
    event.respondWith(fetch(event.request));
});
