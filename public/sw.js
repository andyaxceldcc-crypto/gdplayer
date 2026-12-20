const CACHE_VERSION = 191;
const CURRENT_CACHES = {
    prefetch: `gdplayer-v${CACHE_VERSION}`,
    dynamic: `gdplayer-dynamic-v${CACHE_VERSION}`,
};

const mainJsVer = "3.9.8";
const playerJsVer = "4.6.6";
const downloadJsVer = "3.3.8";
const bsDarkCssVer = "1.3.3";
const playerCssVer = "3.3.8";
const assets = [
    `./assets/js/main-v${mainJsVer}.js`,
    `./assets/js/main-v${mainJsVer}.min.js`,
    `./assets/js/player-v${playerJsVer}.min.js`,
    `./assets/js/player-v${playerJsVer}-md.min.js`,
    `./assets/js/download-v${downloadJsVer}.min.js`,
    `./assets/js/download-v${downloadJsVer}-md.min.js`,
    `./assets/css/bs-dark-v${bsDarkCssVer}.css`,
    `./assets/css/bs-dark-v${bsDarkCssVer}.min.css`,
    `./assets/css/player-v${playerCssVer}.css`,
    `./assets/css/player-v${playerCssVer}.min.css`,
    "./assets/js/shaka-player-error-codes.js",
    "./offline.html",
];

const enabledCaches = new Set(["script", "style", "font", "manifest", "image"]);

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CURRENT_CACHES.prefetch).then((cache) => {
            return cache.addAll(assets).catch((err) => {
                console.error("Cache addAll failed:", err);
            });
        }),
    );
    globalThis.skipWaiting();
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => !Object.values(CURRENT_CACHES).includes(key)).map((key) => caches.delete(key)),
            );
        }),
    );
    globalThis.clients.claim();
});

self.addEventListener("fetch", (event) => {
    if (enabledCaches.has(event.request.destination) && !event.request.redirected && !includeURLs(event.request.url)) {
        event.respondWith(handleRequest(event.request));
    }
});

async function handleRequest(request) {
    try {
        // Coba ambil dari cache dulu
        const cachedResponse = await caches.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }

        // Coba fetch dari jaringan
        const fetchResponse = await fetch(request.clone());

        // Jika response OK dan URL termasuk yang ingin di-cache
        if (fetchResponse.ok && includeURLs(request.url)) {
            try {
                const cache = await caches.open(CURRENT_CACHES.dynamic);
                await cache.put(request, fetchResponse.clone());
            } catch (cacheError) {
                console.error("Cache put failed:", cacheError);
                // Lanjutkan meskipun caching gagal
            }
        }

        return fetchResponse;
    } catch (error) {
        console.error("Fetch failed, serving fallback:", error);
        // Jika tidak ada fallback, kembalikan response error sederhana
        return new Response("Network error occurred and no cached version available", {
            status: 408,
            statusText: "Network Error",
        });
    }
}

function includeURLs(url) {
    const allowedDomains = [location.hostname, ".jsdelivr.net", ".cloudflare.com", ".wp.com", "jwpcdn.com"];
    return allowedDomains.some((domain) => url.includes(domain));
}
