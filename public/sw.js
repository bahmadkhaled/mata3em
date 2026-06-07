const STATIC_CACHE = 'Mata3em-v1';
const IMAGE_CACHE = 'Mata3em-images';
const PAGE_CACHE = 'Mata3em-pages';

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE).then((cache) =>
      cache.addAll([
        '/pwa/icon-192.png',
        '/pwa/icon-512.png',
        '/pwa/offline.html',
      ])
    )
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') {
    return;
  }

  const url = new URL(event.request.url);

  if (url.pathname.startsWith('/api/')) {
    return;
  }

  if (event.request.destination === 'image') {
    event.respondWith(
      caches.match(event.request).then((cached) => {
        if (cached) return cached;
        return fetch(event.request).then((response) => {
          if (!response || response.status !== 200) return response;
          const clone = response.clone();
          caches.open(IMAGE_CACHE).then((c) => c.put(event.request, clone));
          return response;
        });
      })
    );
    return;
  }

  if (url.pathname.startsWith('/m/')) {
    event.respondWith(
      fetch(event.request)
        .then((response) => {
          if (!response || response.status !== 200) return response;
          const clone = response.clone();
          caches.open(PAGE_CACHE).then((c) => c.put(event.request, clone));
          return response;
        })
        .catch(() =>
          caches.match(event.request).then(
            (cached) => cached || caches.match('/pwa/offline.html')
          )
        )
    );
  }
});
