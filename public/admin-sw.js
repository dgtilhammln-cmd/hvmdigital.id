// Service Worker PWA Admin HVM Digital (Cache + Real Web Push Notification)
// Prinsip aman: jangan cache POST/AJAX/CSRF/halaman HTML dinamis agar data selalu fresh.
const CACHE_NAME = 'hvm-admin-pwa-v2';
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

// Real Web Push handler (Artikel terpublish & Leads masuk)
self.addEventListener('push', (event) => {
  let payload = {
    title: 'HVM Digital Admin',
    body: 'Ada pembaruan baru di dashboard.',
    url: '/admin',
    tag: 'hvm-admin-notif',
  };

  if (event.data) {
    try {
      payload = Object.assign(payload, event.data.json());
    } catch (e) {
      payload.body = event.data.text() || payload.body;
    }
  }

  event.waitUntil(
    self.registration.showNotification(payload.title, {
      body: payload.body,
      icon: '/admin-pwa-icon-192.png',
      badge: '/admin-pwa-icon-180.png',
      tag: payload.tag || 'hvm-admin-notif',
      renotify: true,
      vibrate: [120, 60, 120],
      data: { url: payload.url || '/admin' },
    })
  );
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  const targetUrl = (event.notification.data && event.notification.data.url) || '/admin';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
      for (const client of windowClients) {
        if (client.url.includes('/admin') && 'focus' in client) {
          client.navigate(targetUrl).catch(() => {});
          return client.focus();
        }
      }
      if (clients.openWindow) {
        return clients.openWindow(targetUrl);
      }
    })
  );
});
