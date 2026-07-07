const CACHE = 'utangku-v1';
const ASSETS = [
  '/Manajeman-Utang/',
  '/Manajeman-Utang/dashboard.php',
  '/Manajeman-Utang/assets/css/style.css',
  '/Manajeman-Utang/assets/js/script.js'
];

self.addEventListener('install', e => {
  e.waitUntil(
    caches.open(CACHE).then(cache => cache.addAll(ASSETS))
  );
  self.skipWaiting();
});

self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', e => {
  if (e.request.method !== 'GET') return;
  e.respondWith(
    caches.match(e.request).then(res =>
      res || fetch(e.request).then(net =>
        caches.open(CACHE).then(cache => { cache.put(e.request, net.clone()); return net; })
      ).catch(() => caches.match('/Manajeman-Utang/'))
    )
  );
});
