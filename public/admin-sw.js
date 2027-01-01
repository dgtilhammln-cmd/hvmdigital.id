// Service Worker ringan khusus PWA Admin HVM Digital
// Prinsip aman: jangan cache POST/AJAX/CSRF/halaman HTML dinamis agar data selalu fresh.
const CACHE_NAME = 'hvm-admin-pwa-v1';
const STATIC_ASSETS = [
  '/admin-manifest.webmanifest',
  '/admin-pwa-icon-180.png',
  '/admin-pwa-icon-192.png',
  '/admin-pwa-icon-512.png',
  '/images/logohvm.png',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS).catch(() => {})).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  const isStaticIcon = STATIC_ASSETS.includes(url.pathname) || url.pathname.startsWith('/build/assets/');
  if (!isStaticIcon) return;

  event.respondWith(
    caches.match(req).then((cached) => {
      const fetchPromise = fetch(req)
        .then((res) => {
          if (res && res.ok) {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
          }
          return res;
        })
        .catch(() => cached);
      return cached || fetchPromise;
    })
  );
});
