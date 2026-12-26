self.addEventListener('install', e => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(clients.claim()));
self.addEventListener('fetch', e => {
  const url = new URL(e.request.url);
  if (url.hostname.includes('streampanel.online')) return;
  e.respondWith(fetch(e.request).catch(() => caches.match(e.request)));
});